<template>
  <q-page>
    <q-table
      :rows="users"
      :columns="userColums"
      :filter="search"
      :rows-per-page-options="[0]"
      :loading="tableLoading"
      dense
      wrap-cells
    >
      <template v-slot:top-right>
        <q-toolbar>
          <q-btn
            v-if="store.permissions.includes('user create')"
            icon="add_circle_outline"
            @click="showAddUserDialog = true; userCrear = true"
            dense
            label="Agregar Usuario"
            class="q-mr-sm"
            color="green"
            no-caps
          />
          <q-input v-model="search" outlined dense placeholder="Buscar..." />
        </q-toolbar>
      </template>

      <template v-slot:body-cell-permission="props">
        <q-td :props="props">
          <div class="permission-container">
            <template v-if="props.row.permissions && props.row.permissions.length">
              <q-chip
                v-for="p in visiblePermissions(props.row.permissions)"
                :key="p.id"
                dense
                size="sm"
                outline
                color="primary"
                class="q-mr-xs q-mb-xs"
              >
                {{ formatPermissionName(p.name) }}
              </q-chip>

              <q-btn
                v-if="props.row.permissions.length > maxVisiblePermissions"
                flat
                dense
                no-caps
                color="primary"
                class="q-pa-none q-ml-xs"
                :label="`+${props.row.permissions.length - maxVisiblePermissions} más`"
                @click="showPermissions(props.row)"
              />
            </template>

            <q-chip
              v-else
              dense
              size="sm"
              color="grey-5"
              text-color="white"
            >
              Sin permisos
            </q-chip>
          </div>
        </q-td>
      </template>

      <template v-slot:body-cell-option="props">
        <q-td :props="props">
          <q-btn-dropdown
            v-if="store.permissions.includes('user update')"
            dense
            icon="more_vert"
            color="primary"
            no-caps
            label="Opciones"
            class="q-ml-sm"
          >
            <q-list>
              <q-item clickable v-ripple @click="userEdit(props.row)" v-close-popup>
                <q-item-section avatar><q-icon name="edit" /></q-item-section>
                <q-item-section>Editar</q-item-section>
              </q-item>

              <q-item clickable v-ripple @click="userDelete(props.row)" v-close-popup>
                <q-item-section avatar><q-icon name="delete" /></q-item-section>
                <q-item-section>Eliminar</q-item-section>
              </q-item>

              <q-item clickable v-ripple @click="updatePassword(props.row)" v-close-popup>
                <q-item-section avatar><q-icon name="key" /></q-item-section>
                <q-item-section>Cambiar contraseña</q-item-section>
              </q-item>

              <q-item clickable v-ripple @click="updatePermission(props.row)" v-close-popup>
                <q-item-section avatar><q-icon name="lock" /></q-item-section>
                <q-item-section>Modificar permisos</q-item-section>
              </q-item>
            </q-list>
          </q-btn-dropdown>
        </q-td>
      </template>
    </q-table>

    <!-- DIALOG AGREGAR USUARIO -->
    <q-dialog v-model="showAddUserDialog">
      <q-card style="width: 700px; max-width: 85vw">
        <q-card-section class="row items-center">
          <div class="text-h6">Agregar Usuario</div>
        </q-card-section>
        <q-card-section>
          <q-form @submit.prevent="userCreate">
            <q-input v-model="user.name" required outlined label="Nombre" class="q-mb-sm" />
            <q-input v-model="user.email" required outlined label="Correo electrónico" class="q-mb-sm" />
            <q-input v-model="user.username" required outlined label="Nombre de usuario" class="q-mb-sm" />

            <q-input
              v-model="user.password"
              :type="showPassword ? 'text' : 'password'"
              required
              outlined
              label="Contraseña"
              class="q-mb-xs"
              :rules="passwordRules"
            >
              <template v-slot:append>
                <q-icon
                  :name="showPassword ? 'visibility_off' : 'visibility'"
                  class="cursor-pointer"
                  @click="showPassword = !showPassword"
                />
              </template>
            </q-input>

            <div v-if="user.password" class="q-mb-md">
              <div class="row q-gutter-xs q-mb-xs">
                <div
                  v-for="n in 4"
                  :key="n"
                  class="col strength-bar"
                  :style="{ backgroundColor: n <= passwordStrength.score ? passwordStrength.color : '#e0e0e0' }"
                />
              </div>
              <div :style="{ color: passwordStrength.color }" class="text-caption">{{ passwordStrength.label }}</div>
              <div class="text-caption text-grey-6 q-mt-xs">Mínimo 8 caracteres, letras y números requeridos</div>
            </div>

            <q-select v-model="user.role" required outlined label="Rol" :options="roles" class="q-mb-sm" />
            <q-btn :loading="loading" type="submit" color="primary" icon="add_circle_outline" label="Guardar" class="full-width" />
          </q-form>
        </q-card-section>
      </q-card>
    </q-dialog>

    <!-- DIALOG EDITAR USUARIO -->
    <q-dialog v-model="showUpdateUserDialog">
      <q-card style="width: 700px; max-width: 85vw">
        <q-card-section class="row items-center">
          <div class="text-h6">Editar Usuario</div>
        </q-card-section>
        <q-card-section>
          <q-form @submit.prevent="userUpdate">
            <q-input v-model="user.name" required outlined label="Nombre" class="q-mb-sm" />
            <q-input v-model="user.email" required outlined label="Correo electrónico" class="q-mb-sm" />
            <q-input v-model="user.username" required outlined label="Nombre de usuario" class="q-mb-sm" />
            <q-select v-model="user.role" required outlined label="Rol" :options="roles" class="q-mb-sm" />
            <q-btn :loading="loading" type="submit" color="primary" icon="save" label="Guardar" class="full-width" />
          </q-form>
        </q-card-section>
      </q-card>
    </q-dialog>

    <!-- DIALOG PERMISOS -->
    <q-dialog v-model="permissionDialog">
      <q-card style="width: 700px; max-width: 85vw">
        <q-card-section class="row items-center">
          <div class="text-h6">Modificar permisos</div>
        </q-card-section>
        <q-card-section>
          <q-form @submit.prevent="userUpdatePermission">
            <div class="row">
              <q-checkbox
                class="col-6"
                v-for="permission in permissions"
                :key="permission.id"
                v-model="permission.checked"
                :label="permission.name"
              />
            </div>
            <q-btn :loading="loading" type="submit" color="primary" icon="save" label="Guardar" class="full-width" />
          </q-form>
        </q-card-section>
      </q-card>
    </q-dialog>

    <!-- DIALOG VER PERMISOS -->
    <q-dialog v-model="showPermissionsDialog">
      <q-card style="width: 600px; max-width: 85vw">
        <q-card-section class="row items-center justify-between">
          <div class="text-h6">Permisos del usuario</div>
          <q-btn flat round dense icon="close" v-close-popup />
        </q-card-section>
        <q-card-section>
          <div class="row q-col-gutter-sm">
            <div class="col-12 col-sm-6" v-for="p in selectedPermissions" :key="p.id">
              <q-chip class="full-width" outline color="primary">{{ formatPermissionName(p.name) }}</q-chip>
            </div>
          </div>
        </q-card-section>
      </q-card>
    </q-dialog>

    <!-- DIALOG CAMBIAR CONTRASEÑA -->
    <q-dialog v-model="showChangePasswordDialog" persistent>
      <q-card style="width: 500px; max-width: 85vw">
        <q-card-section class="row items-center">
          <div class="text-h6">Cambiar contraseña</div>
        </q-card-section>
        <q-card-section>
          <q-form @submit.prevent="submitChangePassword">
            <q-input
              v-model="newPassword"
              :type="showNewPassword ? 'text' : 'password'"
              outlined
              label="Nueva contraseña"
              class="q-mb-xs"
              :rules="passwordRules"
            >
              <template v-slot:append>
                <q-icon
                  :name="showNewPassword ? 'visibility_off' : 'visibility'"
                  class="cursor-pointer"
                  @click="showNewPassword = !showNewPassword"
                />
              </template>
            </q-input>

            <div v-if="newPassword" class="q-mb-md">
              <div class="row q-gutter-xs q-mb-xs">
                <div
                  v-for="n in 4"
                  :key="n"
                  class="col strength-bar"
                  :style="{ backgroundColor: n <= newPasswordStrength.score ? newPasswordStrength.color : '#e0e0e0' }"
                />
              </div>
              <div :style="{ color: newPasswordStrength.color }" class="text-caption">{{ newPasswordStrength.label }}</div>
              <div class="text-caption text-grey-6 q-mt-xs">Mínimo 8 caracteres, letras y números requeridos</div>
            </div>
          </q-form>
        </q-card-section>
        <q-card-actions align="right">
          <q-btn flat label="Cancelar" color="grey" v-close-popup @click="newPassword = ''" />
          <q-btn :loading="loading" label="Guardar" color="primary" icon="save" @click="submitChangePassword" />
        </q-card-actions>
      </q-card>
    </q-dialog>

  </q-page>
</template>

<script>
import { useCounterStore } from "stores/example-store";

export default {
  name: `User`,
  data () {
    return {
      store: useCounterStore(),
      roles: [
        'Consejo vigilancia',
        'Consejo administrativo',
        'Secretariaria',
        'Gerente',
      ],
      showAddUserDialog: false,
      showUpdateUserDialog: false,
      showPermissionsDialog: false,
      showChangePasswordDialog: false,
      showPassword: false,
      showNewPassword: false,
      newPassword: '',
      selectedUser: null,
      search: '',
      users: [],
      user: {},
      loading: false,
      tableLoading: false, // ✅ NUEVO: loading para la tabla
      userCrear: true,
      maxVisiblePermissions: 3,
      selectedPermissions: [],
      userColums: [
        { name: 'option', field: 'option', label: 'Opciones', align: 'left', sortable: true },
        { name: 'role', field: 'role', label: 'Rol', align: 'left', sortable: true },
        { name: 'name', label: 'Nombre', field: 'name', align: 'left', sortable: true },
        { name: 'permission', label: 'Permisos', field: 'permission', align: 'left', sortable: true },
        { name: 'email', label: 'Correo electrónico', field: 'email', align: 'left', sortable: true },
      ],
      permissionDialog: false,
      permissions: [],
      passwordRules: [
        val => !!val || 'La contraseña es requerida',
        val => val.length >= 8 || 'Mínimo 8 caracteres',
        val => /[a-zA-Z]/.test(val) || 'Debe contener al menos una letra',
        val => /[0-9]/.test(val) || 'Debe contener al menos un número',
      ],
    }
  },

  computed: {
    passwordStrength () {
      return this.calcStrength(this.user.password || '')
    },
    newPasswordStrength () {
      return this.calcStrength(this.newPassword || '')
    }
  },

  methods: {
    calcStrength (val) {
      if (!val) return { score: 0, label: '', color: '' }
      let score = 0
      if (val.length >= 8) score++
      if (/[a-zA-Z]/.test(val)) score++
      if (/[0-9]/.test(val)) score++
      if (/[^a-zA-Z0-9]/.test(val)) score++
      const levels = [
        { score: 1, label: 'Muy débil', color: '#f44336' },
        { score: 2, label: 'Débil', color: '#ff9800' },
        { score: 3, label: 'Buena', color: '#2196f3' },
        { score: 4, label: 'Fuerte', color: '#4caf50' },
      ]
      return levels[score - 1] || { score: 0, label: '', color: '' }
    },

    visiblePermissions (permissions) {
      return permissions.slice(0, this.maxVisiblePermissions)
    },

    showPermissions (row) {
      this.selectedPermissions = row.permissions || []
      this.showPermissionsDialog = true
    },

    formatPermissionName (name) {
      if (!name) return ''
      return name
        .replace(/create/g, 'crear')
        .replace(/read/g, 'leer')
        .replace(/update/g, 'actualizar')
        .replace(/delete/g, 'eliminar')
    },

    userUpdatePermission () {
      this.loading = true
      const permissions = this.permissions.filter(p => p.checked)
      const permissionsUser = permissions.map(p => p.name)
      this.$api.post('attach', {
        user_id: this.user.id,
        permission: permissionsUser
      }).then(() => {
        this.usersGet()
        this.loading = false
        this.permissionDialog = false
        this.$q.notify({ color: 'positive', message: 'Permisos actualizados', icon: 'check_circle' })
      }).catch(error => {
        this.loading = false
        this.$q.notify({ color: 'negative', message: error.response?.data?.message || 'Error al actualizar permisos', icon: 'warning' })
      })
    },

    updatePermission (user) {
      this.user = user
      this.permissionDialog = true
      this.permissions.forEach(permission => {
        permission.checked = false
        this.user.permissions.forEach(userPermission => {
          if (permission.id === userPermission.id) permission.checked = true
        })
      })
    },

    userUpdate () {
      this.loading = true
      this.$api.put(`user/${this.user.id}`, this.user)
        .then(() => {
          this.loading = false
          this.showUpdateUserDialog = false
          this.$q.notify({ color: 'green-4', textColor: 'white', icon: 'check_circle', message: 'Usuario actualizado' })
          this.user = {}
          this.usersGet()
        })
        .catch(() => {
          this.loading = false
          this.$q.notify({ color: 'red-4', textColor: 'white', icon: 'error', message: 'Error al actualizar usuario' })
        })
    },

    // ✅ CORREGIDO: agregado try/catch/finally para que el spinner siempre pare
    usersGet () {
      this.tableLoading = true
      this.$api.get('user')
        .then(response => {
          this.users = response.data ?? []
        })
        .catch(() => {
          this.users = []
          this.$q.notify({ color: 'negative', message: 'Error al cargar usuarios', icon: 'warning' })
        })
        .finally(() => {
          this.tableLoading = false // ✅ Siempre se detiene el spinner
        })
    },

    userCreate () {
      this.loading = true
      const request = this.userCrear
        ? this.$api.post('user', this.user)
        : this.$api.put('user/' + this.user.id, this.user)

      request.then(() => {
        this.usersGet()
        this.showAddUserDialog = false
        this.user = {}
        this.loading = false
      }).catch(error => {
        this.loading = false
        this.$q.notify({ color: 'negative', message: error.response?.data?.message || 'Error al guardar', icon: 'report_problem', position: 'top' })
      })
    },

    userEdit (user) {
      this.user = { ...user }
      this.userCrear = false
      this.showUpdateUserDialog = true
    },

    updatePassword (user) {
      this.selectedUser = user
      this.newPassword = ''
      this.showNewPassword = false
      this.showChangePasswordDialog = true
    },

    submitChangePassword () {
      const valid = this.passwordRules.every(rule => rule(this.newPassword) === true)
      if (!valid) {
        this.$q.notify({ color: 'negative', message: 'La contraseña no cumple los requisitos', icon: 'warning', position: 'top' })
        return
      }
      this.loading = true
      this.$api.put(`updatePassword/${this.selectedUser.id}`, { password: this.newPassword })
        .then(() => {
          this.loading = false
          this.showChangePasswordDialog = false
          this.newPassword = ''
          this.$q.notify({ color: 'green-4', textColor: 'white', icon: 'check_circle', position: 'top', message: 'Contraseña actualizada' })
        })
        .catch(err => {
          this.loading = false
          this.$q.notify({ color: 'red-4', textColor: 'white', icon: 'error', position: 'top', message: err.response?.data?.message || 'Error al cambiar contraseña' })
        })
    },

    userDelete (user) {
      this.$q.dialog({
        title: 'Eliminar',
        message: '¿Está seguro de eliminar el usuario?',
        ok: 'Sí',
        cancel: 'No'
      }).onOk(() => {
        this.tableLoading = true
        this.$api.delete('user/' + user.id)
          .then(() => {
            this.usersGet()
          })
          .catch(() => {
            this.tableLoading = false
            this.$q.notify({ color: 'negative', message: 'Error al eliminar usuario', icon: 'warning' })
          })
      })
    }
  },

  created () {
    // ✅ CORREGIDO: agregado catch para que no quede colgado si falla
    this.$api.get('permissions')
      .then(response => {
        this.permissions = response.data ?? []
      })
      .catch(() => {
        this.permissions = []
      })
    this.usersGet()
  }
}
</script>

<style scoped>
.permission-container {
  max-width: 280px;
  white-space: normal;
  word-break: break-word;
}

.strength-bar {
  height: 6px;
  border-radius: 3px;
  transition: background-color 0.3s;
}
</style>