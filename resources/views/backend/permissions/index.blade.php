@extends('backend.master')

@section('title', 'Role Permissions')

@section('content')

<style>
/* ======= Permission Page Custom Styles ======= */
.perm-page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 32px 36px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
}
.perm-page-header::before {
    content: '';
    position: absolute;
    right: -40px; top: -40px;
    width: 200px; height: 200px;
    background: rgba(255,255,255,0.07);
    border-radius: 50%;
}
.perm-page-header::after {
    content: '';
    position: absolute;
    right: 60px; bottom: -60px;
    width: 140px; height: 140px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}
.perm-page-header h3 { color: #fff; font-size: 1.7rem; font-weight: 700; margin: 0; }
.perm-page-header p  { color: rgba(255,255,255,0.75); margin: 6px 0 0; font-size: 0.95rem; }
.perm-page-header .badge-role {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(255,255,255,0.18); color: #fff;
    border-radius: 30px; padding: 5px 16px; font-size: 0.82rem;
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255,255,255,0.25);
}

/* ======= Role Cards ======= */
.role-card { border: none; border-radius: 20px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.1); transition: transform 0.25s, box-shadow 0.25s; }
.role-card:hover { transform: translateY(-4px); box-shadow: 0 16px 45px rgba(0,0,0,0.15); }

.role-card-header {
    padding: 22px 24px;
    display: flex; align-items: center; justify-content: space-between;
}
.role-card-header.admin-header   { background: linear-gradient(135deg, #f5365c, #f56036); }
.role-card-header.manager-header { background: linear-gradient(135deg, #fb6340, #fbb140); }
.role-card-header.member-header  { background: linear-gradient(135deg, #11cdef, #1171ef); }

.role-icon-wrap {
    width: 52px; height: 52px;
    background: rgba(255,255,255,0.2); border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem; color: #fff;
}
.role-title { color: #fff; font-size: 1.2rem; font-weight: 700; margin: 0; }
.role-subtitle { color: rgba(255,255,255,0.8); font-size: 0.8rem; margin: 0; }

/* ======= Module Groups ======= */
.module-group {
    border-bottom: 1px solid #f0f0f0;
    padding: 14px 20px;
    transition: background 0.2s;
}
.module-group:hover { background: #fafbff; }
.module-group:last-child { border-bottom: none; }
.module-label {
    font-size: 0.72rem; font-weight: 700; letter-spacing: 0.06em;
    color: #8898aa; text-transform: uppercase; margin-bottom: 10px;
    display: flex; align-items: center; gap: 6px;
}

/* ======= Toggle Switch ======= */
.toggle-switch { display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 6px; }
.toggle-switch input[type="checkbox"] { display: none; }
.toggle-track {
    width: 38px; height: 20px; border-radius: 20px;
    background: #e0e0e0; position: relative;
    transition: background 0.25s;
    flex-shrink: 0;
}
.toggle-track::after {
    content: ''; position: absolute;
    top: 3px; left: 3px;
    width: 14px; height: 14px;
    border-radius: 50%; background: #fff;
    transition: transform 0.25s, box-shadow 0.25s;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
}
.toggle-switch input:checked + .toggle-track { background: #b66dff; }
.toggle-switch input:checked + .toggle-track::after { transform: translateX(18px); }

.perm-view   input:checked + .toggle-track { background: #11cdef; }
.perm-create input:checked + .toggle-track { background: #2dce89; }
.perm-edit   input:checked + .toggle-track { background: #fb6340; }
.perm-delete input:checked + .toggle-track { background: #f5365c; }
.perm-manage input:checked + .toggle-track { background: #b66dff; }

.toggle-label-text {
    font-size: 0.82rem; color: #525f7f;
    display: flex; align-items: center; gap: 5px;
    user-select: none;
}
.perm-badge {
    display: inline-flex; align-items: center; gap: 3px;
    font-size: 0.7rem; padding: 2px 8px; border-radius: 20px; font-weight: 600;
}
.badge-view   { background: #e3f9ff; color: #11cdef; }
.badge-create { background: #e3fff4; color: #2dce89; }
.badge-edit   { background: #fff3ec; color: #fb6340; }
.badge-delete { background: #ffe9ec; color: #f5365c; }
.badge-manage { background: #f0e6ff; color: #b66dff; }

/* ======= Select All / Deselect All ======= */
.btn-select-all {
    font-size: 0.75rem; padding: 4px 12px; border-radius: 30px;
    background: rgba(255,255,255,0.2); color: #fff;
    border: 1px solid rgba(255,255,255,0.4);
    transition: all 0.2s; cursor: pointer;
}
.btn-select-all:hover { background: rgba(255,255,255,0.35); color: #fff; }

/* ======= Disabled (Admin full access) ======= */
.toggle-switch.disabled-perm { opacity: 0.6; cursor: not-allowed; }

/* ======= Save button ======= */
.save-bar {
    position: sticky; bottom: 0;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(10px);
    border-top: 1px solid #eee;
    padding: 14px 0;
    text-align: right;
    z-index: 100;
    border-radius: 0 0 16px 16px;
}
</style>

{{-- Header --}}
<div class="perm-page-header">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h3><i class="mdi mdi-shield-account me-2"></i>Role Permission Manager</h3>
            <p>Assign granular access control to each role. Changes apply immediately after saving.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge-role"><i class="mdi mdi-shield-crown"></i> Admin: Full Access</span>
            <span class="badge-role"><i class="mdi mdi-account-tie"></i> Manager: Configurable</span>
            <span class="badge-role"><i class="mdi mdi-account"></i> Member: Configurable</span>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success border-0 rounded-3 mb-4 d-flex align-items-center gap-2" role="alert" style="background:#e3fff4;">
    <i class="mdi mdi-check-circle text-success fs-5"></i>
    <span>{{ session('success') }}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('permissions.update') }}" id="permForm">
    @csrf

    <div class="row g-4">
        @foreach($roles as $role)
        @php
            $isAdmin = $role === 'Admin';
            $headerClass = $isAdmin ? 'admin-header' : ($role === 'Manager' ? 'manager-header' : 'member-header');
            $icon = $isAdmin ? 'mdi-shield-crown' : ($role === 'Manager' ? 'mdi-account-tie' : 'mdi-account');
            $subtitle = $isAdmin ? 'Full system access — cannot be restricted' : ($role === 'Manager' ? 'Can manage daily operations' : 'Limited self-service access');
        @endphp
        <div class="col-md-4">
            <div class="role-card card h-100">
                {{-- Card Header --}}
                <div class="role-card-header {{ $headerClass }}">
                    <div class="d-flex align-items-center gap-3">
                        <div class="role-icon-wrap">
                            <i class="mdi {{ $icon }}"></i>
                        </div>
                        <div>
                            <p class="role-title">{{ $role }}</p>
                            <p class="role-subtitle">{{ $subtitle }}</p>
                        </div>
                    </div>
                    @if(!$isAdmin)
                    <button type="button" class="btn-select-all" data-role="{{ $role }}">
                        Select All
                    </button>
                    @else
                    <span style="font-size:0.78rem;color:rgba(255,255,255,0.75);">🔒 Locked</span>
                    @endif
                </div>

                {{-- Permissions per module --}}
                <div class="card-body p-0">
                    @foreach($permissions as $module => $perms)
                    @php
                        $moduleIcons = [
                            'Meal Tracker'    => 'mdi-food',
                            'Bazar Tracker'   => 'mdi-cart',
                            'Deposit Tracker' => 'mdi-cash-multiple',
                            'Bills Tracker'   => 'mdi-receipt',
                            'Daily Menu'      => 'mdi-silverware-variant',
                            'Month Summary'   => 'mdi-calculator',
                            'User Management' => 'mdi-account-multiple',
                            'Permissions'     => 'mdi-shield-account',
                        ];
                        $mIcon = $moduleIcons[$module] ?? 'mdi-folder';
                    @endphp
                    <div class="module-group">
                        <div class="module-label">
                            <i class="mdi {{ $mIcon }}"></i> {{ $module }}
                        </div>
                        <div class="row g-1">
                            @foreach($perms as $perm)
                            @php
                                $label   = explode('.', $perm)[1];
                                $icon2   = match($label) { 'view'=>'mdi-eye','create'=>'mdi-plus','edit'=>'mdi-pencil','delete'=>'mdi-delete','manage'=>'mdi-cog',default=>'mdi-check' };
                                $badge   = 'badge-'.$label;
                                $wrapCls = 'perm-'.$label;
                                $checked = $isAdmin || in_array($perm, $rolePerms[$role]);
                                $uid     = 'p_'.$role.'_'.str_replace('.','_',$perm);
                            @endphp
                            <div class="col-6">
                                <label class="toggle-switch {{ $wrapCls }} {{ $isAdmin ? 'disabled-perm' : '' }}" for="{{ $uid }}">
                                    <input type="checkbox"
                                           id="{{ $uid }}"
                                           name="permissions[{{ $role }}][]"
                                           value="{{ $perm }}"
                                           data-role="{{ $role }}"
                                           class="role-perm-cb"
                                           {{ $checked ? 'checked' : '' }}
                                           {{ $isAdmin ? 'disabled' : '' }}>
                                    <div class="toggle-track"></div>
                                    <span class="toggle-label-text">
                                        <span class="perm-badge {{ $badge }}">
                                            <i class="mdi {{ $icon2 }}"></i> {{ ucfirst($label) }}
                                        </span>
                                    </span>
                                    @if($isAdmin)
                                    <input type="hidden" name="permissions[{{ $role }}][]" value="{{ $perm }}">
                                    @endif
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Sticky save bar --}}
    <div class="save-bar mt-4">
        <button type="submit" class="btn btn-gradient-primary btn-lg px-5 me-2">
            <i class="mdi mdi-content-save me-2"></i> Save Permissions
        </button>
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
    </div>
</form>

@endsection

@section('scripts')
<script>
    // Select All / Deselect All toggle per role
    document.querySelectorAll('.btn-select-all').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var role = this.dataset.role;
            var checkboxes = document.querySelectorAll('.role-perm-cb[data-role="' + role + '"]');
            var allChecked = Array.from(checkboxes).every(cb => cb.checked);
            checkboxes.forEach(cb => { cb.checked = !allChecked; });
            this.textContent = allChecked ? 'Select All' : 'Deselect All';
        });
    });
</script>
@endsection
