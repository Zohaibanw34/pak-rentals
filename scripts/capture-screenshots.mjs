import { spawn } from 'node:child_process';
import { mkdir, mkdtemp, writeFile, rm } from 'node:fs/promises';
import os from 'node:os';
import path from 'node:path';

const EDGE_PATH = 'C:\\Program Files (x86)\\Microsoft\\Edge\\Application\\msedge.exe';
const DEBUG_PORT = 9222;
const DEBUG_BASE = `http://127.0.0.1:${DEBUG_PORT}`;
const BASE_URL = 'http://127.0.0.1:8000';
const OUTPUT_DIR = path.resolve('presentation-screenshots');

const PUBLIC_PAGES = [
  ['01-home', '/'],
  ['02-browse', '/browse'],
  ['03-showcase', '/showcase'],
  ['04-listing-detail', '/listings/1'],
  ['05-login', '/login'],
  ['06-register', '/register'],
  ['07-forgot-password', '/forgot-password'],
  ['08-reset-password', '/reset-password/demo-token'],
  ['09-terms', '/terms-of-service'],
  ['10-privacy-policy', '/privacy-policy'],
];

const HOST_PAGES = [
  ['11-host-dashboard', '/dashboard'],
  ['12-host-profile', '/user/profile'],
  ['13-create-listing', '/listings/create'],
  ['14-edit-listing', '/listings/1/edit'],
  ['15-listing-availability', '/listings/1/availability'],
  ['16-host-inbox', '/inbox'],
  ['17-host-notifications', '/notifications'],
  ['18-create-report', '/reports/create'],
];

const RENTER_PAGES = [
  ['19-renter-dashboard', '/dashboard'],
  ['20-booking-pay', '/bookings/1/pay'],
  ['21-booking-handover', '/bookings/2/handover'],
  ['22-renter-inbox', '/inbox'],
];

const ADMIN_PAGES = [
  ['23-admin-dashboard', '/admin'],
  ['24-admin-users', '/admin/users'],
  ['25-admin-listings', '/admin/listings'],
  ['26-admin-bookings', '/admin/bookings'],
  ['27-admin-reports', '/admin/reports'],
  ['28-admin-payouts', '/admin/payouts'],
];

const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

const CAPTURE_SETS = {
  public: {
    pages: PUBLIC_PAGES,
  },
  host: {
    pages: HOST_PAGES,
    credentials: {
      email: 'host@pakrentals.test',
      password: 'password',
    },
  },
  renter: {
    pages: RENTER_PAGES,
    credentials: {
      email: 'renter@pakrentals.test',
      password: 'password',
    },
  },
  admin: {
    pages: ADMIN_PAGES,
    credentials: {
      email: 'admin@pakrentals.test',
      password: 'Admin123456',
    },
  },
};

class CdpClient {
  constructor(wsUrl) {
    this.ws = new WebSocket(wsUrl);
    this.nextId = 1;
    this.pending = new Map();
    this.opened = new Promise((resolve, reject) => {
      this.ws.addEventListener('open', resolve, { once: true });
      this.ws.addEventListener('error', reject, { once: true });
    });

    this.ws.addEventListener('message', (event) => {
      const message = JSON.parse(event.data);

      if (!message.id) {
        return;
      }

      const callbacks = this.pending.get(message.id);

      if (!callbacks) {
        return;
      }

      this.pending.delete(message.id);

      if (message.error) {
        callbacks.reject(new Error(message.error.message));
      } else {
        callbacks.resolve(message.result);
      }
    });
  }

  async init() {
    await this.opened;
  }

  async send(method, params = {}) {
    const id = this.nextId++;

    const response = new Promise((resolve, reject) => {
      this.pending.set(id, { resolve, reject });
    });

    this.ws.send(JSON.stringify({ id, method, params }));

    return response;
  }

  async close() {
    this.ws.close();
  }
}

async function waitForJson(url, timeoutMs = 15000) {
  const deadline = Date.now() + timeoutMs;

  while (Date.now() < deadline) {
    try {
      const response = await fetch(url);

      if (response.ok) {
        return response.json();
      }
    } catch {
      // retry until timeout
    }

    await sleep(250);
  }

  throw new Error(`Timed out waiting for ${url}`);
}

async function launchEdge() {
  const userDataDir = await mkdtemp(path.join(os.tmpdir(), 'pak-rentals-edge-'));
  const args = [
    `--remote-debugging-port=${DEBUG_PORT}`,
    `--user-data-dir=${userDataDir}`,
    '--headless',
    '--disable-gpu',
    '--hide-scrollbars',
    '--disable-features=msCrashReporting',
    '--window-size=1440,3200',
    'about:blank',
  ];

  const proc = spawn(EDGE_PATH, args, {
    stdio: 'ignore',
    detached: false,
  });

  await waitForJson(`${DEBUG_BASE}/json/version`);

  let target;

  try {
    const response = await fetch(`${DEBUG_BASE}/json/new?about:blank`, { method: 'PUT' });
    target = await response.json();
  } catch {
    const targets = await waitForJson(`${DEBUG_BASE}/json/list`);
    target = targets.find((item) => item.type === 'page');
  }

  if (!target?.webSocketDebuggerUrl) {
    throw new Error('Could not find Edge debugger target.');
  }

  const client = new CdpClient(target.webSocketDebuggerUrl);
  await client.init();
  await client.send('Page.enable');
  await client.send('Runtime.enable');
  await client.send('Network.enable');
  await client.send('Emulation.setDeviceMetricsOverride', {
    width: 1440,
    height: 3200,
    deviceScaleFactor: 1,
    mobile: false,
  });

  return { client, proc, userDataDir };
}

async function shutdownEdge({ client, proc, userDataDir }) {
  try {
    await client.close();
  } catch {
    // ignore close issues
  }

  if (proc && !proc.killed) {
    proc.kill();
  }

  await sleep(500);
  await rm(userDataDir, { recursive: true, force: true });
}

async function waitUntilReady(client, expectedPath = null) {
  for (let attempt = 0; attempt < 60; attempt++) {
    try {
      const result = await client.send('Runtime.evaluate', {
        expression: `({
          ready: document.readyState,
          path: location.pathname,
          href: location.href,
        })`,
        returnByValue: true,
      });

      const value = result?.result?.value;

      if (!value) {
        await sleep(250);
        continue;
      }

      const pathOk = expectedPath ? value.path === expectedPath : true;

      if (value.ready === 'complete' && pathOk) {
        return value;
      }
    } catch {
      // retry
    }

    await sleep(250);
  }

  return null;
}

async function navigate(client, url) {
  await client.send('Page.navigate', { url });
  await waitUntilReady(client, new URL(url).pathname);
  await sleep(2500);
}

async function login(client, email, password) {
  await navigate(client, `${BASE_URL}/login`);

  await client.send('Runtime.evaluate', {
    expression: `(() => {
      const emailInput = document.querySelector('input[name="email"]');
      const passwordInput = document.querySelector('input[name="password"]');
      const form = document.querySelector('form[action$="/login"]') || document.querySelector('form');

      if (!emailInput || !passwordInput || !form) {
        return 'missing-login-form';
      }

      emailInput.value = ${JSON.stringify(email)};
      emailInput.dispatchEvent(new Event('input', { bubbles: true }));
      emailInput.dispatchEvent(new Event('change', { bubbles: true }));

      passwordInput.value = ${JSON.stringify(password)};
      passwordInput.dispatchEvent(new Event('input', { bubbles: true }));
      passwordInput.dispatchEvent(new Event('change', { bubbles: true }));

      form.submit();
      return 'submitted';
    })()`,
    returnByValue: true,
    awaitPromise: true,
  });

  for (let attempt = 0; attempt < 40; attempt++) {
    const result = await client.send('Runtime.evaluate', {
      expression: 'location.pathname',
      returnByValue: true,
    });

    const pathname = result?.result?.value;

    if (pathname && pathname !== '/login') {
      break;
    }

    await sleep(500);
  }

  await sleep(2500);
}

async function capturePage(client, fileName, route) {
  const url = `${BASE_URL}${route}`;
  await navigate(client, url);

  const metrics = await client.send('Page.getLayoutMetrics');
  const contentHeight = Math.ceil(metrics.cssContentSize?.height ?? 3200);
  const contentWidth = Math.ceil(metrics.cssContentSize?.width ?? 1440);

  await client.send('Emulation.setDeviceMetricsOverride', {
    width: Math.max(1440, contentWidth),
    height: Math.min(Math.max(contentHeight, 3200), 12000),
    deviceScaleFactor: 1,
    mobile: false,
  });

  await sleep(1000);

  const screenshot = await client.send('Page.captureScreenshot', {
    format: 'png',
    fromSurface: true,
    captureBeyondViewport: true,
  });

  await writeFile(path.join(OUTPUT_DIR, `${fileName}.png`), Buffer.from(screenshot.data, 'base64'));
  console.log(`Saved ${fileName}.png`);
}

async function captureSet(label, pages, credentials = null) {
  console.log(`Starting ${label} capture...`);
  const browser = await launchEdge();

  try {
    if (credentials) {
      await login(browser.client, credentials.email, credentials.password);
    }

    for (const [name, route] of pages) {
      await capturePage(browser.client, name, route);
    }
  } finally {
    await shutdownEdge(browser);
  }
}

async function main() {
  await mkdir(OUTPUT_DIR, { recursive: true });
  const requestedSets = process.argv.slice(2);
  const labels = requestedSets.length > 0 ? requestedSets : Object.keys(CAPTURE_SETS);

  for (const label of labels) {
    const set = CAPTURE_SETS[label];

    if (!set) {
      throw new Error(`Unknown capture set "${label}". Available sets: ${Object.keys(CAPTURE_SETS).join(', ')}`);
    }

    await captureSet(label, set.pages, set.credentials ?? null);
  }
}

main().catch((error) => {
  console.error(error);
  process.exitCode = 1;
});
