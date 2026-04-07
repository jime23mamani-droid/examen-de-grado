<template>
  <q-layout view="lHh Lpr lFf">
    <q-page-container class="login-bg">
      <q-page class="flex flex-center">
        <div class="login-wrapper">

          <!-- Partículas decorativas -->
          <div class="particle p1"></div>
          <div class="particle p2"></div>
          <div class="particle p3"></div>
          <div class="particle p4"></div>

          <q-card flat class="login-card">

            <!-- Header -->
            <div class="login-header">
              <!-- Banda de colores superior -->
              <div class="color-stripe">
                <div class="stripe red"></div>
                <div class="stripe yellow"></div>
                <div class="stripe green"></div>
              </div>

              <!-- Logo -->
              <div class="logo-container">
                <q-img
                  src="http://localhost:8000/JB.png"
                  width="180px"
                  height="180px"
                />
              </div>

              <div class="header-text">
                <div class="text-overline q-mt-sm" style="color:rgba(255,255,255,0.6);letter-spacing:3px;font-size:10px">SISTEMA DE ACCESO</div>
                <div class="coop-name">COOPERATIVA MINERA</div>
                <div class="coop-sub">NUEVA SAN PABLO R.L.</div>
              </div>
            </div>

            <!-- Divider -->
            <div class="tri-divider">
              <span class="dot red-dot"></span>
              <span class="dot yellow-dot"></span>
              <span class="dot green-dot"></span>
            </div>

            <!-- Formulario -->
            <q-card-section class="q-px-xl q-pb-xl q-pt-md">
              <q-form @submit.prevent="login">
                <div class="row q-gutter-y-md">

                  <div class="col-12">
                    <label class="field-label">Usuario</label>
                    <q-input
                      outlined
                      v-model="email"
                      placeholder="Ingresa tu usuario"
                      required
                      class="custom-input"
                      dense
                    >
                      <template v-slot:prepend>
                        <q-icon name="person_outline" size="18px" style="color:#c05621"/>
                      </template>
                    </q-input>
                  </div>

                  <div class="col-12">
                    <label class="field-label">Contraseña</label>
                    <q-input
                      outlined
                      v-model="password"
                      placeholder="••••••••"
                      :type="typePassword ? 'password' : 'text'"
                      required
                      class="custom-input"
                      dense
                    >
                      <template v-slot:prepend>
                        <q-icon name="lock_outline" size="18px" style="color:#c05621"/>
                      </template>
                      <template v-slot:append>
                        <q-icon
                          @click="typePassword = !typePassword"
                          :name="typePassword ? 'visibility_off' : 'visibility'"
                          size="18px"
                          style="color:#9ca3af"
                          class="cursor-pointer"
                        />
                      </template>
                    </q-input>
                  </div>

                  <div class="col-12 row items-center justify-between q-mt-xs">
                    <q-checkbox
                      v-model="remember"
                      label="Recuérdame"
                      size="28px"
                      color="orange-8"
                      class="remember-check"
                    />
                    <a href="" class="forgot-link">¿Olvidaste tu contraseña?</a>
                  </div>

                  <div class="col-12 q-mt-sm">
                    <q-btn
                      :loading="loading"
                      class="full-width login-btn"
                      label="Iniciar Sesión"
                      type="submit"
                      no-caps
                      unelevated
                    >
                      <template v-slot:loading>
                        <q-spinner-dots color="white" size="24px" />
                      </template>
                    </q-btn>
                  </div>

                </div>
              </q-form>
            </q-card-section>

            <!-- Footer banda tricolor -->
            <div class="footer-stripe">
              <div class="footer-stripe-bar red"></div>
              <div class="footer-stripe-bar yellow"></div>
              <div class="footer-stripe-bar green"></div>
            </div>
            <div class="login-footer">
              <q-icon name="security" size="11px" class="q-mr-xs" style="color:#9ca3af"/>
              <span>Conexión segura y cifrada</span>
            </div>

          </q-card>
        </div>
      </q-page>
    </q-page-container>
  </q-layout>
</template>

<script>
import { useCounterStore } from "stores/example-store";
export default {
  name: `Login`,
  data() {
    return {
      email: '',
      password: '',
      remember: false,
      typePassword: true,
      loading: false,
      store: useCounterStore()
    }
  },
  mounted() {
    if (this.store.isLogged) {
      this.$router.push('/')
    }
  },
  methods: {
    login() {
      this.loading = true
      this.$api.post('login', {
        email: this.email,
        password: this.password,
      }).then(res => {
        this.store.user = res.data.user
        this.store.permissions = res.data.user.permissions.map(p => p.name)
        this.store.isLogged = true
        this.$api.defaults.headers.common['Authorization'] = 'Bearer ' + res.data.token
        localStorage.setItem('tokenTor', res.data.token)
        this.$q.notify({ message: 'Bienvenido', color: 'positive', icon: 'check_circle', position: 'top' })
        this.$router.push('/')
      }).catch(error => {
        console.log(error)
        const message = error.response?.data?.message ?? 'Error de conexión, intenta de nuevo'
        this.$q.notify({ message, color: 'negative', position: 'top', timeout: 2000 })
      }).finally(() => {
        this.loading = false
      })
    }
  }
}
</script>

<style scoped>
/* ── Fondo ── */
.login-bg {
  min-height: 100vh;
  background: linear-gradient(145deg, #1a1a1a 0%, #2d2d2d 50%, #1f1f1f 100%);
  position: relative;
  overflow: hidden;
}

/* ── Partículas flotantes ── */
.particle {
  position: fixed;
  border-radius: 50%;
  pointer-events: none;
  animation: float 8s ease-in-out infinite;
}
.p1 { width:300px; height:300px; top:-80px; right:-60px;  background:radial-gradient(circle, rgba(197,48,48,0.12) 0%, transparent 70%); animation-delay:0s; }
.p2 { width:250px; height:250px; bottom:-60px; left:-40px; background:radial-gradient(circle, rgba(214,158,46,0.1) 0%, transparent 70%);  animation-delay:2s; }
.p3 { width:180px; height:180px; top:40%;  left:5%;       background:radial-gradient(circle, rgba(39,103,73,0.1) 0%, transparent 70%);  animation-delay:4s; }
.p4 { width:120px; height:120px; bottom:20%; right:5%;    background:radial-gradient(circle, rgba(197,48,48,0.08) 0%, transparent 70%); animation-delay:6s; }

@keyframes float {
  0%,100% { transform: translateY(0px); }
  50%      { transform: translateY(-20px); }
}

/* ── Wrapper ── */
.login-wrapper {
  width: 100%;
  max-width: 410px;
  padding: 16px;
  position: relative;
  z-index: 1;
  animation: slideUp 0.5s ease-out;
}
@keyframes slideUp {
  from { opacity:0; transform:translateY(24px); }
  to   { opacity:1; transform:translateY(0); }
}

/* ── Card ── */
.login-card {
  background: #ffffff;
  border-radius: 18px !important;
  overflow: hidden;
  box-shadow: 0 30px 70px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.05);
}

/* ── Banda tricolor superior ── */
.color-stripe {
  display: flex;
  height: 5px;
}
.stripe, .footer-stripe-bar { flex: 1; }
.stripe.red,     .footer-stripe-bar.red    { background: #c53030; }
.stripe.yellow,  .footer-stripe-bar.yellow { background: #d69e2e; }
.stripe.green,   .footer-stripe-bar.green  { background: #276749; }

/* ── Header ── */
.login-header {
  background: linear-gradient(160deg, #1a1a1a 0%, #2c2c2c 100%);
  padding: 24px 24px 20px;
  text-align: center;
}

/* ── Logo ── */
.logo-container {
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 16px auto 0;
}

/* ── Textos del header ── */
.coop-name {
  font-size: 14px;
  font-weight: 900;
  color: #ffffff;
  letter-spacing: 2px;
  margin-top: 12px;
  line-height: 1.2;
}
.coop-sub {
  font-size: 10.5px;
  font-weight: 500;
  color: rgba(255,255,255,0.5);
  letter-spacing: 1.5px;
  margin-top: 2px;
}

/* ── Tri-divider puntos ── */
.tri-divider {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background: linear-gradient(160deg, #1a1a1a 0%, #2c2c2c 100%);
  padding: 0 0 20px;
}
.dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  display: inline-block;
}
.red-dot    { background: #c53030; box-shadow: 0 0 6px #c53030; }
.yellow-dot { background: #d69e2e; box-shadow: 0 0 6px #d69e2e; width:11px; height:11px; }
.green-dot  { background: #276749; box-shadow: 0 0 6px #276749; }

/* ── Labels ── */
.field-label {
  display: block;
  font-size: 10.5px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: #374151;
  margin-bottom: 6px;
}

/* ── Inputs ── */
.custom-input :deep(.q-field__control) {
  border-radius: 10px !important;
  background: #fafafa;
}
.custom-input :deep(.q-field--outlined .q-field__control:before) {
  border-color: #e5e7eb;
  border-width: 1.5px;
}
.custom-input :deep(.q-field--outlined.q-field--focused .q-field__control:before) {
  border-color: #c05621;
}
.custom-input :deep(.q-field--outlined.q-field--focused .q-field__control) {
  box-shadow: 0 0 0 3px rgba(192,86,33,0.12);
}

/* ── Checkbox ── */
.remember-check :deep(.q-checkbox__label) {
  font-size: 13px;
  color: #374151;
}

/* ── Forgot ── */
.forgot-link {
  font-size: 12.5px;
  color: #c05621;
  text-decoration: none;
  font-weight: 600;
  transition: color 0.2s;
}
.forgot-link:hover { color: #9c4221; text-decoration: underline; }

/* ── Botón ── */
.login-btn {
  height: 50px;
  border-radius: 12px !important;
  background: linear-gradient(135deg, #c53030 0%, #9b2c2c 50%, #276749 100%) !important;
  color: white !important;
  font-size: 15px !important;
  font-weight: 700 !important;
  letter-spacing: 0.5px;
  box-shadow: 0 4px 18px rgba(197,48,48,0.4);
  transition: all 0.25s ease !important;
  position: relative;
  overflow: hidden;
}
.login-btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 100%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.12), transparent);
  transition: left 0.4s ease;
}
.login-btn:hover::before { left: 100%; }
.login-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 24px rgba(197,48,48,0.5) !important;
}
.login-btn:active { transform: translateY(0); }

/* ── Footer ── */
.footer-stripe {
  display: flex;
  height: 4px;
  margin-top: 8px;
}
.login-footer {
  padding: 10px;
  text-align: center;
  font-size: 11px;
  color: #9ca3af;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>