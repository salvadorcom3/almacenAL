{{-- Se incluye desde users/create con @includeIf. Consulta el Directorio Activo y rellena el formulario. --}}
<div class="p-4 rounded-xl border border-sky-200 bg-sky-50 space-y-3">
    <div class="flex flex-wrap items-center gap-4">
        <span class="text-xs font-bold uppercase text-sky-900">Tipo de cuenta</span>
        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 cursor-pointer">
            <input type="radio" name="auth_source" value="local" checked onchange="toggleAuthSource()"> Local (contraseña propia)
        </label>
        <label class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 cursor-pointer">
            <input type="radio" name="auth_source" value="ldap" {{ old('auth_source') === 'ldap' ? 'checked' : '' }} onchange="toggleAuthSource()"> Directorio Activo (LDAP)
        </label>
    </div>

    <div id="ldapLookupBox" class="hidden space-y-2">
        <div class="flex gap-2">
            <input type="text" id="ldapLookupInput" placeholder="usuario o correo institucional" autocomplete="off"
                   class="flex-1 px-3.5 py-2.5 bg-white border border-sky-200 rounded-xl text-xs focus:ring-2 focus:ring-slate-900 outline-none">
            <button type="button" id="ldapLookupBtn" onclick="ldapLookup()" class="px-4 py-2.5 bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-xs font-semibold rounded-xl shadow-sm cursor-pointer">Buscar en el directorio</button>
        </div>
        <p id="ldapLookupMsg" class="text-[11px] font-medium text-slate-600"></p>
        <p class="text-[11px] text-slate-500">La contraseña no se define aquí: el usuario ingresará con la de su cuenta institucional.</p>
    </div>
</div>

<script>
    function toggleAuthSource() {
        const ldap = document.querySelector('input[name="auth_source"]:checked')?.value === 'ldap';
        document.getElementById('ldapLookupBox').classList.toggle('hidden', !ldap);
        document.getElementById('localPasswordBox')?.classList.toggle('hidden', ldap);
        ['user_password', 'user_password_confirmation'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.required = !ldap; if (ldap) el.value = ''; }
        });
    }

    async function ldapLookup() {
        const input = document.getElementById('ldapLookupInput');
        const msg = document.getElementById('ldapLookupMsg');
        const btn = document.getElementById('ldapLookupBtn');
        msg.className = 'text-[11px] font-medium text-slate-600';
        msg.textContent = 'Consultando el Directorio Activo...';
        btn.disabled = true;
        try {
            const res = await fetch("{{ route('users.ldap-search') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                body: JSON.stringify({ login: input.value })
            });
            const data = await res.json();
            if (data.success) {
                const d = data.data, f = document.getElementById('userCreateForm');
                const set = (name, v) => { const el = f.querySelector(`[name="${name}"]`); if (el && v) el.value = v; };
                set('name', d.name); set('email', d.email); set('username', d.username); set('department', d.department);
                msg.className = 'text-[11px] font-bold text-emerald-700';
                msg.textContent = `Encontrado: ${d.name}${d.title ? ' — ' + d.title : ''}. Revise los datos y elija el rol.`;
            } else {
                msg.className = 'text-[11px] font-bold ' + (data.already_registered ? 'text-amber-700' : 'text-rose-700');
                msg.textContent = data.message || 'No se pudo consultar el directorio.';
            }
        } catch (e) {
            msg.className = 'text-[11px] font-bold text-rose-700';
            msg.textContent = 'No se pudo contactar al servidor.';
        } finally {
            btn.disabled = false;
        }
    }

    document.addEventListener('DOMContentLoaded', toggleAuthSource);
</script>
