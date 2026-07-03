@php
    $authedGuest = auth('guests')->user();
@endphp

@if ($authedGuest)
    <style>
        .acct-nav-wrap { position: relative; }

        .acct-nav-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #E8651A;
            color: #fff;
            border: 2px solid rgba(255,255,255,0.5);
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.15s, transform 0.15s;
        }

        .acct-nav-avatar:hover { border-color: #fff; transform: translateY(-1px); }

        .acct-nav-dropdown {
            position: absolute;
            top: calc(100% + 0.75rem);
            right: 0;
            width: 240px;
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 12px 36px rgba(15,45,82,0.22);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-6px);
            transition: opacity 0.15s, transform 0.15s, visibility 0.15s;
            z-index: 200;
        }

        .acct-nav-dropdown.open { opacity: 1; visibility: visible; transform: translateY(0); }

        .acct-nav-header { padding: 1rem 1.1rem; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
        .acct-nav-name  { font-size: 0.9rem; font-weight: 700; color: #0f2d52; }
        .acct-nav-email { font-size: 0.78rem; color: #64748b; margin-top: 0.15rem; word-break: break-all; }

        .acct-nav-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.1rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .acct-nav-link:hover { background: #fff5ee; color: #ea6c00; }

        .acct-nav-signout-form { border-top: 1px solid #e2e8f0; }

        .acct-nav-signout {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.75rem 1.1rem;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            color: #dc2626;
            background: none;
            border: none;
            cursor: pointer;
            text-align: left;
            transition: background 0.15s;
        }

        .acct-nav-signout:hover { background: #fef2f2; }
    </style>

    <div class="acct-nav-wrap">
        <button type="button" class="acct-nav-avatar" onclick="window.__toggleAcctNav(event)" aria-label="Account menu">
            {{ strtoupper(substr($authedGuest->name, 0, 1)) }}
        </button>
        <div class="acct-nav-dropdown" id="acctNavDropdown">
            <div class="acct-nav-header">
                <div class="acct-nav-name">{{ $authedGuest->name }}</div>
                <div class="acct-nav-email">{{ $authedGuest->email }}</div>
            </div>
            <a href="{{ route('account.bookings') }}" class="acct-nav-link">Booking History</a>
            <a href="{{ route('account.profile') }}" class="acct-nav-link">Profile Settings</a>
            <form method="POST" action="{{ route('account.logout') }}" class="acct-nav-signout-form">
                @csrf
                <button type="submit" class="acct-nav-signout">Sign Out</button>
            </form>
        </div>
    </div>

    <script>
        window.__toggleAcctNav = function (e) {
            e.stopPropagation();
            document.getElementById('acctNavDropdown').classList.toggle('open');
        };
        document.addEventListener('click', function (e) {
            const dd = document.getElementById('acctNavDropdown');
            if (dd && !dd.contains(e.target)) dd.classList.remove('open');
        });
    </script>
@else
    <a href="{{ route('login') }}" class="{{ $loginClass ?? 'btn-nav-login' }}">Log In</a>
@endif
