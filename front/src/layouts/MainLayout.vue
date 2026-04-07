<template>
  <q-layout view="lHh Lpr lFf">

    <!-- ── HEADER ── -->
    <q-header class="main-header">
      <div class="header-top-stripe">
        <div class="stripe-r"></div>
        <div class="stripe-y"></div>
        <div class="stripe-g"></div>
      </div>
      <q-toolbar class="header-toolbar">
        <q-btn
          flat dense round
          icon="menu"
          class="menu-btn"
          aria-label="Menu"
          @click="toggleLeftDrawer"
        />

        <div class="header-brand">
          <q-avatar size="36px" class="brand-avatar">
            <q-img src="http://localhost:8000/JB.png" />
          </q-avatar>
          <div class="brand-text">
            <span class="brand-name">COOP. MINERA</span>
            <span class="brand-sub">Nueva San Pablo R.L.</span>
          </div>
        </div>

        <q-space />

        <q-btn flat no-caps class="user-btn">
          <q-avatar size="32px">
            <q-icon name="account_circle" size="30px" color="white"/>
          </q-avatar>
          <div class="user-info">
            <span class="user-name">{{ store.user.name }}</span>
          </div>
          <q-icon name="expand_more" size="16px" class="q-ml-xs"/>
          <q-menu class="user-menu" anchor="bottom right" self="top right">
            <div class="menu-header">
              <q-icon name="account_circle" size="40px" color="white"/>
              <div class="menu-user-info">
                <div class="menu-user-name">{{ store.user.name }}</div>
                <div class="menu-user-role">{{ store.user.role }}</div>
              </div>
            </div>
            <q-separator />
            <q-list class="menu-list">
              <q-item clickable v-ripple class="menu-item">
                <q-item-section avatar>
                  <q-icon name="perm_contact_calendar" size="18px"/>
                </q-item-section>
                <q-item-section>Mi perfil</q-item-section>
              </q-item>
              <q-item clickable v-ripple class="menu-item menu-item-danger" @click="logout">
                <q-item-section avatar>
                  <q-icon name="logout" size="18px"/>
                </q-item-section>
                <q-item-section>Cerrar sesión</q-item-section>
              </q-item>
            </q-list>
          </q-menu>
        </q-btn>
      </q-toolbar>
    </q-header>

    <!-- ── DRAWER ── -->
    <q-drawer
      v-model="leftDrawerOpen"
      show-if-above
      :width="220"
      style="background: #161616 !important;"
    >
      <div class="drawer-header">
        <div class="drawer-logo">
          <q-img src="http://localhost:8000/JB.png" width="64px" height="64px" />
        </div>
        <div class="drawer-user-name">{{ store.user.username }}</div>
        <q-badge class="drawer-badge" :label="store.user.role" />
      </div>

      <div class="drawer-stripe">
        <div class="ds-r"></div>
        <div class="ds-y"></div>
        <div class="ds-g"></div>
      </div>

      <div class="nav-section-label">NAVEGACIÓN</div>

      <q-list class="nav-list">

        <q-item clickable exact to="/" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_home" size="20px"/>
          </q-item-section>
          <q-item-section>Principal</q-item-section>
        </q-item>

        <q-item
          v-if="store.permissions.includes('user create')||store.permissions.includes('user read')||store.permissions.includes('user update')||store.permissions.includes('user delete')"
          clickable exact to="user" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_people" size="20px"/>
          </q-item-section>
          <q-item-section>Usuarios</q-item-section>
        </q-item>

        <q-item
          v-if="store.permissions.includes('contratista create')||store.permissions.includes('contratista read')||store.permissions.includes('contratista update')||store.permissions.includes('contratista delete')"
          clickable exact to="contratista" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="work_outline" size="20px"/>
          </q-item-section>
          <q-item-section>Contratistas</q-item-section>
        </q-item>

        <q-item
          v-if="store.permissions.includes('conductor create')||store.permissions.includes('conductor read')||store.permissions.includes('conductor update')||store.permissions.includes('conductor delete')"
          clickable exact to="driver" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_legend_toggle" size="20px"/>
          </q-item-section>
          <q-item-section>Conductores</q-item-section>
        </q-item>

        <q-item
          v-if="store.permissions.includes('transporte create')||store.permissions.includes('transporte read')||store.permissions.includes('transporte update')||store.permissions.includes('transporte delete')"
          clickable exact to="transporte" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_directions_bus_filled" size="20px"/>
          </q-item-section>
          <q-item-section>Transporte</q-item-section>
        </q-item>

        <q-item
          v-if="store.permissions.includes('empresa create')||store.permissions.includes('empresa read')||store.permissions.includes('empresa update')||store.permissions.includes('empresa delete')"
          clickable exact to="empresa" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_business" size="20px"/>
          </q-item-section>
          <q-item-section>Empresa</q-item-section>
        </q-item>

        <q-item
          v-if="store.permissions.includes('tornaguia create')||store.permissions.includes('tornaguia read')||store.permissions.includes('tornaguia update')||store.permissions.includes('tornaguia delete')"
          clickable exact to="tornaguia" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_description" size="20px"/>
          </q-item-section>
          <q-item-section>Tornaguias</q-item-section>
        </q-item>

        <q-item clickable exact to="reportes" class="nav-item" active-class="nav-item-active">
          <q-item-section avatar>
            <q-icon name="o_insert_chart" size="20px"/>
          </q-item-section>
          <q-item-section>Reportes</q-item-section>
        </q-item>

      </q-list>

      <div class="drawer-footer">
        <q-icon name="security" size="12px" class="q-mr-xs"/>
        Sistema seguro v1.0
      </div>

    </q-drawer>

    <!-- ── CONTENIDO ── -->
    <q-page-container class="page-container">
      <router-view/>
    </q-page-container>

  </q-layout>
</template>

<script>
import { useCounterStore } from "stores/example-store";

export default {
  name: 'MainLayout',
  data() {
    return {
      loading: false,
      url: process.env.API,
      leftDrawerOpen: false,
      search: '',
      store: useCounterStore(),
    }
  },
  methods: {
    logout() {
      this.$q.dialog({
        message: '¿Quieres cerrar sesión?',
        title: "Salir",
        ok: { push: true },
        cancel: { push: true, color: 'negative' }
      }).onOk(() => {
        this.$q.loading.show()
        this.$api.post('logout').then(() => {
          this.$api.defaults.headers.common['Authorization'] = ''
          this.store.user = {}
          this.store.negocio = {}
          this.store.userChat = {}
          localStorage.removeItem('tokenJor')
          this.store.isLogged = false
          this.$router.push('/login')
          this.$q.loading.hide()
        })
      })
    },
    toggleLeftDrawer() {
      this.leftDrawerOpen = !this.leftDrawerOpen
    }
  }
}
</script>

<style scoped>
.main-header {
  background: linear-gradient(135deg, #1a1a1a 0%, #2c2c2c 100%) !important;
  box-shadow: 0 2px 16px rgba(0,0,0,0.4) !important;
}
.header-top-stripe {
  display: flex;
  height: 3px;
}
.stripe-r { flex:1; background:#c53030; }
.stripe-y { flex:1; background:#d69e2e; }
.stripe-g { flex:1; background:#276749; }
.header-toolbar {
  padding: 6px 16px;
  min-height: 56px;
}
.menu-btn {
  color: rgba(255,255,255,0.8) !important;
  margin-right: 8px;
}
.header-brand {
  display: flex;
  align-items: center;
  gap: 10px;
}
.brand-avatar {
  border: 1.5px solid rgba(214,158,46,0.5);
  box-shadow: 0 0 10px rgba(214,158,46,0.2);
}
.brand-text {
  display: flex;
  flex-direction: column;
  line-height: 1.1;
}
.brand-name {
  font-size: 13px;
  font-weight: 800;
  color: #ffffff;
  letter-spacing: 1.5px;
}
.brand-sub {
  font-size: 10px;
  color: rgba(255,255,255,0.5);
  letter-spacing: 0.5px;
}
.user-btn {
  color: white !important;
  border-radius: 20px !important;
  padding: 4px 12px !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  transition: all 0.2s !important;
}
.user-btn:hover {
  background: rgba(255,255,255,0.08) !important;
  border-color: rgba(255,255,255,0.3) !important;
}
.user-info {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  margin-left: 8px;
}
.user-name {
  font-size: 13px;
  font-weight: 600;
  color: white;
}
.page-container {
  background: #f4f6f8;
}
</style>

<style>
/* ── FONDO DRAWER ── */
.q-drawer {
  background: #161616 !important;
}
.q-drawer__content {
  background: #161616 !important;
}

/* ── HEADER DRAWER ── */
.drawer-header {
  padding: 24px 16px 16px;
  text-align: center;
  background: linear-gradient(160deg, #1a1a1a 0%, #252525 100%);
}
.drawer-logo {
  display: flex;
  justify-content: center;
  margin-bottom: 10px;
}
.drawer-user-name {
  font-size: 14px;
  font-weight: 700;
  color: #ffffff !important;
  letter-spacing: 0.5px;
}
.drawer-badge {
  margin-top: 4px;
  background: #276749 !important;
  font-size: 10px !important;
  letter-spacing: 1px;
  text-transform: uppercase;
  padding: 2px 8px !important;
}
.drawer-stripe {
  display: flex;
  height: 3px;
}
.ds-r { flex:1; background:#c53030; }
.ds-y { flex:1; background:#d69e2e; }
.ds-g { flex:1; background:#276749; }

.nav-section-label {
  font-size: 9px;
  font-weight: 700;
  letter-spacing: 2px;
  color: rgba(255,255,255,0.25) !important;
  padding: 16px 20px 6px;
  text-transform: uppercase;
}

.nav-list { padding: 4px 8px !important; }

/* ── NAV ITEMS ── */
.nav-item {
  border-radius: 10px !important;
  margin-bottom: 2px !important;
  min-height: 44px !important;
  transition: all 0.2s ease !important;
  color: rgba(255,255,255,0.75) !important;
}
.nav-item .q-item__section {
  color: rgba(255,255,255,0.75) !important;
}
.nav-item .q-icon {
  color: rgba(255,255,255,0.4) !important;
}
.nav-item:hover {
  background: rgba(255,255,255,0.07) !important;
}
.nav-item:hover .q-item__section {
  color: #ffffff !important;
}
.nav-item:hover .q-icon {
  color: #d69e2e !important;
}

/* ── ITEM ACTIVO ── */
.nav-item-active {
  background: linear-gradient(135deg, rgba(197,48,48,0.25) 0%, rgba(39,103,73,0.25) 100%) !important;
  border-left: 3px solid #d69e2e !important;
}
.nav-item-active .q-item__section {
  color: #ffffff !important;
}
.nav-item-active .q-icon {
  color: #d69e2e !important;
}

/* ── DRAWER FOOTER ── */
.drawer-footer {
  position: absolute;
  bottom: 0;
  left: 0; right: 0;
  padding: 12px 16px;
  font-size: 10px;
  color: rgba(255,255,255,0.2) !important;
  display: flex;
  align-items: center;
  justify-content: center;
  border-top: 1px solid rgba(255,255,255,0.05);
}

/* ── MENÚ USUARIO ── */
.user-menu {
  background: #1e1e1e !important;
  border-radius: 12px !important;
  border: 1px solid rgba(255,255,255,0.1) !important;
  min-width: 200px;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0,0,0,0.5) !important;
}
.menu-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px;
  background: linear-gradient(135deg, #c53030 0%, #276749 100%);
}
.menu-user-info { flex: 1; }
.menu-user-name {
  font-size: 14px;
  font-weight: 700;
  color: white !important;
}
.menu-user-role {
  font-size: 11px;
  color: rgba(255,255,255,0.7) !important;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.menu-list { padding: 4px !important; }
.menu-item {
  border-radius: 8px !important;
  margin: 2px 4px !important;
  font-size: 13px !important;
  color: rgba(255,255,255,0.8) !important;
}
.menu-item:hover { background: rgba(255,255,255,0.08) !important; }
.menu-item-danger:hover {
  background: rgba(197,48,48,0.2) !important;
  color: #fc8181 !important;
}
</style>