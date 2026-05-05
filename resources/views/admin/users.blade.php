<x-app-layout>
    <div class="max-w-[1500px] mx-auto min-h-[calc(100vh-80px)] relative z-10 py-6 px-4">
        <div class="flex flex-col md:flex-row gap-6">

            @include('admin.partials.sidebar')

            <div class="flex-1 min-w-0">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-8 pr-fade-up">
                    <div>
                        <h2 class="text-[28px] font-bold text-white mb-1 flex items-center gap-3">
                            <span class="text-[var(--color-accent-purple)] drop-shadow-[0_0_10px_rgba(161,140,209,0.5)]">👥</span>
                            User Management
                        </h2>
                        <p class="text-[14px] text-[var(--color-text-secondary)] font-medium">
                            Verify identities, assign roles, and manage account access.
                        </p>
                    </div>
                    <div class="text-[13px] text-[var(--color-text-muted)] font-medium pr-glass px-4 py-2 rounded-xl border border-black/10 dark:border-white/10">
                        {{ $users->total() }} total users
                    </div>
                </div>

                @if(session('success'))
                <div class="pr-glass border-l-4 border-[var(--color-accent-cyan)] px-5 py-4 rounded-xl mb-6 flex items-center gap-3 pr-fade-up">
                    <span class="text-[var(--color-accent-cyan)]">✓</span>
                    <span class="text-white font-medium text-[14px]">{{ session('success') }}</span>
                </div>
                @endif

                {{-- Table --}}
                <div class="pr-glass rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 pr-fade-up pr-delay-1">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[900px]">
                            <thead class="bg-black/5 dark:bg-white/5 border-b border-black/10 dark:border-white/10">
                                <tr>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">User</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Contact</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Role</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Status</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Joined</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse($users as $user)
                                @php
                                    $isSuspended = is_null($user->email_verified_at);
                                    $isSelf      = $user->id === auth()->id();
                                    $currentRole = $user->roles->first()?->name ?? 'user';
                                @endphp
                                <tr class="hover:bg-black/5 dark:bg-white/5 transition-colors group {{ $isSuspended ? 'opacity-60' : '' }}"
                                    x-data="{ roleOpen: false }">

                                    {{-- User details --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[var(--color-accent-purple)] to-[var(--color-accent-pink)] p-[1px] shrink-0">
                                                <div class="w-full h-full bg-[var(--color-bg-surface)] rounded-full flex items-center justify-center text-[12px] font-bold text-white">
                                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div class="min-w-0">
                                                <div class="text-[14px] font-bold text-white group-hover:text-[var(--color-accent-purple)] transition-colors truncate">
                                                    {{ $user->name }}
                                                    @if($isSelf)
                                                        <span class="ml-1 text-[10px] text-[var(--color-accent-cyan)] font-bold">(you)</span>
                                                    @endif
                                                </div>
                                                <div class="text-[12px] text-[var(--color-text-secondary)] truncate">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Contact / CNIC --}}
                                    <td class="py-4 px-6">
                                        <div class="text-[12px] text-[var(--color-text-secondary)] space-y-0.5">
                                            @if($user->phone)
                                                <div>📞 {{ $user->phone }}</div>
                                            @endif
                                            @if($user->city)
                                                <div>📍 {{ $user->city }}{{ $user->tehsil ? ', '.$user->tehsil : '' }}</div>
                                            @endif
                                            @if($user->cnic)
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-[var(--color-text-muted)]">🪪</span>
                                                    <span class="font-mono text-[11px]">{{ $user->cnic }}</span>
                                                    @if($user->verified_at)
                                                        <span class="text-emerald-400 text-[10px] font-bold">✓ ID Verified</span>
                                                    @else
                                                        <span class="text-amber-400 text-[10px] font-bold">Unverified</span>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="text-[var(--color-text-muted)] text-[11px] italic">No CNIC on file</div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Role --}}
                                    <td class="py-4 px-6">
                                        @php
                                            $roleColors = [
                                                'admin'     => 'bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] border-[var(--color-accent-cyan)]/30',
                                                'moderator' => 'bg-[var(--color-accent-purple)]/20 text-[var(--color-accent-purple)] border-[var(--color-accent-purple)]/30',
                                                'user'      => 'bg-black/10 dark:bg-white/10 text-white/70 border-black/10 dark:border-white/10',
                                            ];
                                            $rc = $roleColors[$currentRole] ?? 'bg-black/10 dark:bg-white/10 text-white/70 border-black/10 dark:border-white/10';
                                        @endphp
                                        <div class="relative" x-data="{ open: false }">
                                            <button @click="open = !open" @click.outside="open = false"
                                                    class="flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[10px] font-bold uppercase tracking-wider transition-all hover:brightness-125 {{ $rc }}
                                                           {{ $isSelf ? 'cursor-not-allowed opacity-60' : 'cursor-pointer' }}"
                                                    {{ $isSelf ? 'disabled' : '' }}>
                                                {{ $currentRole }}
                                                @if(!$isSelf)
                                                    <svg class="w-3 h-3 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                                    </svg>
                                                @endif
                                            </button>

                                            @if(!$isSelf)
                                            <div x-show="open"
                                                 x-transition:enter="transition ease-out duration-150"
                                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                                 class="absolute left-0 top-full mt-1 z-30 pr-glass rounded-xl border border-white/15 shadow-[0_10px_30px_rgba(0,0,0,0.6)] overflow-hidden min-w-[130px]">
                                                @foreach(['user', 'moderator', 'admin'] as $role)
                                                <form method="POST" action="{{ route('admin.users.role', $user) }}">
                                                    @csrf
                                                    <input type="hidden" name="role" value="{{ $role }}">
                                                    <button type="submit"
                                                            class="w-full text-left px-4 py-2.5 text-[12px] font-semibold transition-colors
                                                                   {{ $currentRole === $role
                                                                       ? 'text-[var(--color-accent-cyan)] bg-[var(--color-accent-cyan)]/10'
                                                                       : 'text-[var(--color-text-secondary)] hover:text-white hover:bg-black/10 dark:bg-white/10' }}">
                                                        {{ ucfirst($role) }}
                                                        @if($currentRole === $role) ✓ @endif
                                                    </button>
                                                </form>
                                                @endforeach
                                            </div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-4 px-6">
                                        <div class="flex flex-col gap-1.5">
                                            @if($isSuspended)
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-red-500/20 text-red-400 border-red-500/30 w-fit">
                                                    🚫 Suspended
                                                </span>
                                            @elseif($user->email_verified_at)
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-emerald-500/20 text-emerald-400 border-emerald-500/30 w-fit">
                                                    ✓ Active
                                                </span>
                                            @endif
                                            @if($user->verified_at)
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-blue-500/20 text-blue-400 border-blue-500/30 w-fit">
                                                    🪪 ID Verified
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Joined --}}
                                    <td class="py-4 px-6 text-[13px] text-[var(--color-text-secondary)] font-medium whitespace-nowrap">
                                        {{ $user->created_at->format('M d, Y') }}
                                        <div class="text-[11px] text-[var(--color-text-muted)]">{{ $user->created_at->diffForHumans() }}</div>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-end gap-2 flex-wrap">

                                            {{-- Verify CNIC --}}
                                            @if($user->cnic)
                                            <form method="POST" action="{{ route('admin.users.verify', $user) }}">
                                                @csrf
                                                <button type="submit"
                                                        title="{{ $user->verified_at ? 'Remove ID verification' : 'Mark CNIC as verified' }}"
                                                        class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wide transition-all
                                                               {{ $user->verified_at
                                                                   ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30 hover:bg-blue-500/10'
                                                                   : 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 hover:shadow-[0_0_12px_rgba(16,185,129,0.3)]' }}">
                                                    {{ $user->verified_at ? '🪪 Unverify' : '🪪 Verify ID' }}
                                                </button>
                                            </form>
                                            @endif

                                            {{-- Suspend / Restore --}}
                                            @if(!$isSelf)
                                            <form method="POST" action="{{ route('admin.users.suspend', $user) }}"
                                                  x-data="{ confirm: false }">
                                                @csrf
                                                <button x-show="!confirm"
                                                        @click.prevent="confirm = true"
                                                        type="button"
                                                        class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wide transition-all
                                                               {{ $isSuspended
                                                                   ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30'
                                                                   : 'bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20' }}">
                                                    {{ $isSuspended ? '✓ Restore' : '🚫 Suspend' }}
                                                </button>
                                                <div x-show="confirm" x-transition class="flex items-center gap-1.5">
                                                    <span class="text-[11px] text-white/50">Sure?</span>
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold
                                                                   {{ $isSuspended ? 'bg-emerald-500 text-white' : 'bg-red-500 text-white' }}">
                                                        Yes
                                                    </button>
                                                    <button @click="confirm = false" type="button"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-black/10 dark:bg-white/10 text-white/60 hover:text-white">
                                                        No
                                                    </button>
                                                </div>
                                            </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-[14px] text-[var(--color-text-muted)]">No users found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                    <div class="px-6 py-4 border-t border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
                        {{ $users->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
