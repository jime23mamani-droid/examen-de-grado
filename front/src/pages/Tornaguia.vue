<template>
  <q-page class="q-pa-md bg-grey-1">

    <!-- Filtros superiores -->
    <div class="row q-col-gutter-md q-mb-md items-end">
      <div class="col-12 col-sm-3" v-if="store.permissions.includes('tornaguia read')">
        <div class="filter-label">Fecha Desde</div>
        <q-input outlined dense type="date" v-model="fecha1" bg-color="white" class="filter-input" />
      </div>
      <div class="col-12 col-sm-3" v-if="store.permissions.includes('tornaguia read')">
        <div class="filter-label">Fecha Hasta</div>
        <q-input outlined dense type="date" v-model="fecha2" bg-color="white" class="filter-input" />
      </div>
      <div class="col-12 col-sm-3">
        <div class="filter-label">Estado</div>
        <q-select
          v-model="estadoAprobado"
          :options="['Aprobado', 'Pendiente']"
          outlined dense clearable bg-color="white"
          class="filter-input"
        />
      </div>
      <div class="col-12 col-sm-3 flex items-end" v-if="store.permissions.includes('tornaguia read')">
        <q-btn
          icon="search" color="primary" label="Buscar"
          @click="buscar" :loading="loading"
          unelevated class="full-width buscar-btn" no-caps
        />
      </div>
    </div>

    <!-- Tabla -->
    <q-card flat class="tabla-card">

      <!-- Header de la tabla -->
      <div class="tabla-header row items-center q-px-md q-py-sm">
        <div class="col row items-center q-gutter-sm">
          <q-icon name="description" size="20px" color="white" />
          <span class="text-white text-subtitle2 text-weight-bold">Tornaguías</span>
          <q-badge color="white" text-color="primary" class="q-px-sm">{{ tornaguias.length }}</q-badge>
        </div>
        <div class="col-auto row q-gutter-sm items-center">
          <q-btn
            v-if="store.permissions.includes('tornaguia read')"
            flat dense unelevated no-caps
            color="white" icon="download"
            :label="$q.screen.lt.md ? '' : 'Excel'"
            @click="tornaguiaDownload" :loading="loading"
            class="excel-btn"
          />
          <q-btn
            v-if="store.permissions.includes('tornaguia create')"
            unelevated no-caps
            color="white" text-color="primary"
            icon="add" :label="$q.screen.lt.md ? '' : 'Nueva Tornaguía'"
            @click="tornaguiaClick" :loading="loading"
            class="nueva-btn"
          />
          <q-input
            v-model="search" dense outlined
            placeholder="Buscar..."
            bg-color="white" class="buscar-input"
            style="min-width:180px"
          >
            <template v-slot:prepend>
              <q-icon name="search" size="16px" color="grey-6" />
            </template>
          </q-input>
        </div>
      </div>

      <q-table
        :rows="tornaguias"
        :columns="tornaguiaColums"
        :filter="search"
        :rows-per-page-options="[0]"
        :loading="loading"
        flat dense
        separator="none"
        class="tornaguia-table"
      >
        <!-- Header de columnas -->
        <template v-slot:header="props">
          <q-tr :props="props" class="table-col-header">
            <q-th
              v-for="col in props.cols"
              :key="col.name"
              :props="props"
              class="text-caption text-weight-bold text-grey-7"
              style="border-bottom: 2px solid #e0e0e0;"
            >
              {{ col.label }}
            </q-th>
          </q-tr>
        </template>

        <!-- Filas -->
        <template v-slot:body="props">
          <q-tr :props="props" class="table-row">

            <!-- Opciones -->
            <q-td auto-width>
              <div class="row q-gutter-xs action-btns">
                <q-btn
                  v-if="store.permissions.includes('tornaguia update')"
                  round flat dense size="sm"
                  icon="edit" color="primary"
                  @click="ver(props.row)"
                >
                  <q-tooltip>Modificar</q-tooltip>
                </q-btn>
                <q-btn
                  v-if="store.permissions.includes('tornaguia read')"
                  round flat dense size="sm"
                  icon="visibility" color="teal"
                  @click="abrirVista(props.row)"
                >
                  <q-tooltip>Ver</q-tooltip>
                </q-btn>
                <q-btn
                  v-if="store.permissions.includes('tornaguia read')"
                  round flat dense size="sm"
                  icon="print" color="grey-7"
                  @click="abrirImpresion(props.row)"
                >
                  <q-tooltip>Imprimir</q-tooltip>
                </q-btn>
              </div>
            </q-td>

            <!-- Número -->
            <q-td>
              <span class="text-weight-bold text-grey-9">N°{{ props.row.numero }}</span>
            </q-td>

            <!-- Estado -->
            <q-td>
              <div
                class="estado-chip"
                :class="props.row.aprobado === 'Aprobado' ? 'estado-aprobado' : 'estado-pendiente'"
              >
                <q-icon
                  :name="props.row.aprobado === 'Aprobado' ? 'check_circle' : 'hourglass_empty'"
                  size="13px" class="q-mr-xs"
                />
                {{ props.row.aprobado }}
              </div>
            </q-td>

            <!-- Fecha -->
            <q-td>
              <div class="text-caption text-grey-8">
                <q-icon name="event" size="12px" class="q-mr-xs text-grey-5" />
                {{ props.row.fecha }}
              </div>
              <div class="text-caption text-grey-5">
                <q-icon name="schedule" size="12px" class="q-mr-xs" />
                {{ props.row.hora ? props.row.hora.substring(0, 5) : '' }}
              </div>
            </q-td>

            <!-- Empresa -->
            <q-td>
              <span class="text-caption text-grey-8">{{ props.row.empresa?.nombre || '—' }}</span>
            </q-td>

            <!-- Contratista -->
            <q-td>
              <span class="text-caption text-grey-8">{{ props.row.contratista?.nombre || '—' }}</span>
            </q-td>

            <!-- Minerales -->
            <q-td>
              <template v-if="props.row.minerales">
                <span
                  v-for="m in props.row.minerales.split(',')"
                  :key="m"
                  class="mineral-badge q-mr-xs"
                >
                  {{ m.trim() }}
                </span>
              </template>
              <span v-else class="text-grey-4">—</span>
            </q-td>

            <!-- Material -->
            <q-td>
              <div
                class="material-chip"
                :class="props.row.tipoMaterial === 'Embolsado' ? 'material-embolsado' : 'material-mineral'"
              >
                <q-icon
                  :name="props.row.tipoMaterial === 'Embolsado' ? 'inventory_2' : 'terrain'"
                  size="12px" class="q-mr-xs"
                />
                {{ props.row.tipoMaterial }}
              </div>
            </q-td>

            <!-- Transporte -->
            <q-td>
              <span class="text-caption">
                <q-icon name="local_shipping" size="12px" class="q-mr-xs text-grey-5" />
                {{ props.row.transporte?.placa || '—' }}
              </span>
            </q-td>

            <!-- Conductor -->
            <q-td>
              <span class="text-caption">
                <q-icon name="person" size="12px" class="q-mr-xs text-grey-5" />
                {{ props.row.driver?.name || '—' }}
              </span>
            </q-td>

            <!-- Usuario -->
            <q-td>
              <span class="text-caption text-grey-6">{{ props.row.user?.name || '—' }}</span>
            </q-td>

          </q-tr>
        </template>

        <!-- Sin datos -->
        <template v-slot:no-data>
          <div class="full-width column flex-center q-py-xl text-grey-4">
            <q-icon name="inbox" size="52px" class="q-mb-sm" />
            <div class="text-subtitle2">Sin tornaguías registradas</div>
            <div class="text-caption">Cambia los filtros y presiona Buscar</div>
          </div>
        </template>

        <template v-slot:bottom="scope">
          <div class="row full-width items-center q-px-md q-py-xs bg-grey-1">
            <span class="text-caption text-grey-6">
              {{ tornaguias.length }} registro{{ tornaguias.length !== 1 ? 's' : '' }} encontrado{{ tornaguias.length !== 1 ? 's' : '' }}
            </span>
          </div>
        </template>
      </q-table>
    </q-card>

    <!-- Diálogo -->
    <q-dialog v-model="showAddTornaguiaDialog" full-width>
      <q-card>
        <div class="dialog-header row items-center q-px-md q-py-sm">
          <q-icon name="description" size="20px" color="white" class="q-mr-sm" />
          <span class="text-white text-subtitle1 text-weight-bold">
            {{ tornaguiaCrear ? 'Nueva Tornaguía' : 'Modificar Tornaguía' }}
          </span>
          <q-space />
          <q-btn icon="close" flat dense round color="white" @click="showAddTornaguiaDialog = false" v-close-popup />
        </div>

        <q-card-section class="q-pa-md">
          <q-form @submit.prevent="submitForm">

            <div class="section-label">DATOS GENERALES</div>
            <div class="row q-col-gutter-sm q-mb-md">
              <div class="col-12 col-md-2">
                <q-input v-model="tornaguia.fecha" type="date" label="Fecha" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-2">
                <q-input v-model="tornaguia.numero" label="Número" outlined dense readonly bg-color="grey-2">
                  <template v-slot:prepend><q-icon name="tag" color="grey-6" size="16px" /></template>
                  <template v-slot:append><q-spinner v-if="loadingNumero" color="primary" size="16px" /></template>
                </q-input>
              </div>
              <div class="col-12 col-md-2">
                <q-input v-model="tornaguia.hora" type="time" label="Hora" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3">
                <q-select v-model="tornaguia.empresa_id" :options="empresas" option-label="label" option-value="value" map-options emit-value label="Empresa Destino" outlined dense :disable="!puedeEditar('Secretariaria')" />
              </div>
              <div class="col-12 col-md-3">
                <q-select v-model="tornaguia.contratista_id" :options="contratistas" option-label="label" option-value="value" map-options emit-value label="Contratista" outlined dense :disable="!puedeEditar('Consejo administrativo')" @update:model-value="onContratistaChange" />
              </div>
            </div>

            <div class="section-label">UBICACIÓN</div>
            <div class="row q-col-gutter-sm q-mb-md">
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.yacimiento" label="Yacimiento" outlined dense :disable="!puedeEditar('Secretariaria')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.trancaSalida" label="Tranca Salida" outlined dense :disable="!puedeEditar('Consejo administrativo')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.cuadrilla" label="Cuadrilla" outlined dense :bg-color="cuadrillaAutoLlenada ? 'blue-1' : ''">
                  <template v-slot:append>
                    <q-icon v-if="cuadrillaAutoLlenada" name="auto_awesome" color="blue" size="16px">
                      <q-tooltip>Auto-llenado desde contratista</q-tooltip>
                    </q-icon>
                  </template>
                </q-input>
              </div>
              <div class="col-12 col-md-3">
                <q-select v-model="tornaguia.departamento" :options="['Oruro','Potosí','La Paz','Cochabamba','Chuquisaca','Tarija','Santa Cruz','Beni','Pando']" label="Departamento" outlined dense :disable="!puedeEditar('Secretariaria')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.centroMinero" label="Centro Minero" outlined dense :disable="!puedeEditar('Secretariaria')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.destino" label="Destino" outlined dense :disable="!puedeEditar('Secretariaria')" />
              </div>
            </div>

            <div class="section-label">TRANSPORTE</div>
            <div class="row q-col-gutter-sm q-mb-md">
              <div class="col-12 col-md-3">
                <q-select v-model="tornaguia.transporte_id" :options="transportes" option-label="label" option-value="value" map-options emit-value label="Transporte" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3">
                <q-select v-model="tornaguia.driver_id" :options="drivers" option-label="label" option-value="value" map-options emit-value label="Conductor" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.nit" label="NIT" outlined dense :disable="!puedeEditar('Consejo administrativo')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.comprador" label="Comprador" outlined dense :disable="!puedeEditar('Secretariaria')" />
              </div>
            </div>

            <div class="section-label">MATERIAL</div>
            <div class="row q-col-gutter-sm q-mb-md">
              <div class="col-12 row items-center q-gutter-md">
                <q-radio v-model="tornaguia.tipoMaterial" val="Mineral" label="Mineral" :disable="!puedeEditar('Consejo vigilancia')" />
                <q-radio v-model="tornaguia.tipoMaterial" val="Embolsado" label="Embolsado" :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 row items-center q-gutter-sm">
                <span class="text-caption text-grey-7">Minerales:</span>
                <q-checkbox v-for="mineral in ['Sn','Ag','Pb','Zn','Otros']" :key="mineral" v-model="tornaguia.mineralesSel" :val="mineral" :label="mineral" :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3" v-if="tornaguia.tipoMaterial === 'Mineral'">
                <q-input v-model="tornaguia.peso" type="number" label="Peso (Toneladas)" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3" v-if="tornaguia.tipoMaterial === 'Embolsado'">
                <q-input v-model="tornaguia.sacos" type="number" label="Cantidad de Sacos" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.lote" label="N° de Lote" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
              <div class="col-12 col-md-3">
                <q-input v-model="tornaguia.broza" label="Kg" outlined dense :disable="!puedeEditar('Consejo vigilancia')" />
              </div>
            </div>

            <div class="section-label">TIPO Y ESTADOS</div>
            <div class="row q-col-gutter-sm q-mb-md">
              <div class="col-12 row items-center q-gutter-md">
                <q-radio v-model="tornaguia.tipo" val="Comercializacion" label="Comercialización" :disable="!puedeEditar('Consejo administrativo')" />
                <q-radio v-model="tornaguia.tipo" val="Tratammiento" label="Tratamiento" :disable="!puedeEditar('Consejo administrativo')" />
              </div>
              <template v-if="tornaguia.tipo === 'Comercializacion'">
                <div class="col-12 col-md-6">
                  <q-input v-model="tornaguia.observacionAdministrativo" label="Observación Administrativo" outlined dense :disable="!puedeEditar('Consejo administrativo')" />
                </div>
                <div class="col-12 col-md-3 flex items-center">
                  <q-checkbox v-model="tornaguia.estadoAdministrativo" label="Aprobado Administrativo" false-value="Pendiente" true-value="Aprobado" :disable="!puedeEditar('Consejo administrativo')" />
                </div>
              </template>
              <template v-if="tornaguia.tipo === 'Tratammiento'">
                <div class="col-12 col-md-6">
                  <q-input v-model="tornaguia.observacionVigilancia" label="Observación Vigilancia" outlined dense :disable="!puedeEditar('Consejo administrativo')" />
                </div>
              </template>
              <div class="col-12 row q-gutter-lg">
                <q-checkbox v-model="tornaguia.aprobado" label="Aprobado" false-value="Pendiente" true-value="Aprobado" :disable="!puedeEditar('Gerente')" />
                <q-checkbox v-model="tornaguia.recibido" label="Recibido" false-value="Pendiente" true-value="Aprobado" :disable="!puedeEditar('Secretariaria')" />
              </div>
            </div>

            <q-separator class="q-mb-md" />

            <q-card-actions align="right" class="q-pa-none">
              <q-btn label="Cancelar" flat color="grey-7" v-close-popup no-caps />
              <q-btn
                :loading="loading" type="submit" unelevated no-caps
                color="primary"
                :icon="tornaguiaCrear ? 'add' : 'save'"
                :label="tornaguiaCrear ? 'Guardar Tornaguía' : 'Guardar Cambios'"
              />
            </q-card-actions>
          </q-form>
        </q-card-section>
      </q-card>
    </q-dialog>

    <div id="myelement" class="hidden"></div>
  </q-page>
</template>

<script>
import { date } from "quasar";
import { useCounterStore } from "stores/example-store";
import xlsx from "json-as-xlsx";
import moment from "moment";

export default {
  name: "Tornaguia",
  data() {
    return {
      store: useCounterStore(),
      showAddTornaguiaDialog: false,
      search: "",
      tornaguias: [],
      tornaguia: {
        fecha: date.formatDate(new Date(), "YYYY-MM-DD"),
        hora: date.formatDate(new Date(), "HH:mm"),
        numero: "", departamento: "Oruro", centroMinero: "San pablo",
        yacimiento: "San pablo", trancaSalida: "", cuadrilla: "",
        transporte_id: null, driver_id: null, empresa_id: null, contratista_id: null,
        nit: "", comprador: "", destino: "", tipoMaterial: "Mineral",
        broza: "", sacos: "", mineralesSel: [], peso: "", cantidad: "", lote: "",
        user_id: null, tipo: "Comercializacion", estadoAdministrativo: "Pendiente",
        observacionAdministrativo: "", observacionVigilancia: "",
        aprobado: "Pendiente", recibido: "Pendiente", minerales: ""
      },
      fecha1: moment().startOf("week").format("YYYY-MM-DD"),
      fecha2: moment().endOf("week").format("YYYY-MM-DD"),
      loading: false, loadingNumero: false, cuadrillaAutoLlenada: false,
      tornaguiaCrear: true, empresas: [], contratistasRaw: [], contratistas: [],
      estadoAprobado: "", transportes: [], drivers: [],
      tornaguiaColums: [
        { name: "option",       field: "option",       label: "",             align: "left" },
        { name: "numero",       field: "numero",       label: "N°",           align: "left", sortable: true },
        { name: "aprobado",     field: "aprobado",     label: "Estado",       align: "left", sortable: true },
        { name: "fecha",        field: (row) => `${row.fecha || ""} ${row.hora ? row.hora.substring(0, 5) : ""}`.trim(), label: "Fecha / Hora", align: "left", sortable: true },
        { name: "empresa",      field: (row) => row.empresa?.nombre || "",     label: "Empresa",     align: "left", sortable: true },
        { name: "contratista",  field: (row) => row.contratista?.nombre || "", label: "Contratista", align: "left", sortable: true },
        { name: "minerales",    field: "minerales",    label: "Minerales",    align: "left", sortable: true },
        { name: "tipoMaterial", field: "tipoMaterial", label: "Material",     align: "left", sortable: true },
        { name: "transporte",   field: (row) => row.transporte?.placa || "",   label: "Transporte",  align: "left", sortable: true },
        { name: "conductor",    field: (row) => row.driver?.name || "",        label: "Conductor",   align: "left", sortable: true },
        { name: "user",         field: (row) => row.user?.name || "",          label: "Usuario",     align: "left", sortable: true }
      ]
    };
  },

  mounted() {
    this.tornaguiasGet();
    this.cargarDatosIniciales();
  },

  computed: {
    role() { return this.store.user?.role || ""; }
  },

  methods: {
    puedeEditar(...rolesPermitidos) {
      return rolesPermitidos.includes(this.role) || this.role === "Consejo administrativo";
    },

    getTornaguiaBase() {
      return {
        fecha: date.formatDate(new Date(), "YYYY-MM-DD"),
        hora: date.formatDate(new Date(), "HH:mm"),
        numero: "", departamento: "Oruro", centroMinero: "San Pablo", yacimiento: "San Pablo",
        trancaSalida: "", cuadrilla: "", transporte_id: null, driver_id: null,
        empresa_id: null, contratista_id: null, nit: "", comprador: "", destino: "",
        tipoMaterial: "Mineral", broza: "", sacos: "", mineralesSel: [], peso: "",
        cantidad: "", lote: "", user_id: this.store.user?.id || null,
        tipo: "Comercializacion", estadoAdministrativo: "Pendiente",
        observacionAdministrativo: "", observacionVigilancia: "",
        aprobado: "Pendiente", recibido: "Pendiente", minerales: ""
      };
    },

    async cargarDatosIniciales() {
      try {
        const response = await this.$api.get("datos");
        this.empresas = (response.data.empresas || []).map((e) => ({ label: e.nombre, value: e.id }));
        this.contratistasRaw = response.data.contratistas || [];
        this.contratistas = this.contratistasRaw.map((c) => ({ label: c.nombre, value: c.id }));
        this.transportes = (response.data.transportes || []).map((t) => ({ label: t.placa, value: t.id }));
        this.drivers = (response.data.drivers || []).map((d) => ({ label: d.name, value: d.id }));
      } catch (error) {
        this.$q.notify({ color: "negative", message: error.response?.data?.message || "Error al cargar datos", icon: "report_problem", position: "top" });
      }
    },

    onContratistaChange(contratoId) {
      const contratista = this.contratistasRaw.find((c) => c.id === contratoId);
      if (contratista && contratista.cuadrilla) {
        this.tornaguia.cuadrilla = contratista.cuadrilla;
        this.cuadrillaAutoLlenada = true;
      } else {
        this.tornaguia.cuadrilla = "";
        this.cuadrillaAutoLlenada = false;
      }
    },

    async obtenerNumeroCorrelativo() {
      this.loadingNumero = true;
      try {
        const response = await this.$api.get("tornaguia/correlativo");
        this.tornaguia.numero = response.data.numero || "";
      } catch {
        const anio = new Date().getFullYear();
        const conteo = this.tornaguias.filter((t) => t.numero && t.numero.startsWith(`${anio}-`)).length;
        this.tornaguia.numero = `${anio}-${String(conteo + 1).padStart(3, "0")}`;
      } finally {
        this.loadingNumero = false;
      }
    },

    submitForm() {
      this.tornaguiaCrear ? this.tornaguiaCreate() : this.tornaguiaUpdate();
    },

    async tornaguiasGet() {
      this.loading = true;
      try {
        const response = await this.$api.post("tornaguiaSearch", {
          fechaDesde: this.fecha1, fechaHasta: this.fecha2, aprobado: this.estadoAprobado
        });
        this.tornaguias = response.data || [];
      } catch (error) {
        this.$q.notify({ color: "negative", message: error.response?.data?.message || "Error al cargar tornaguías", icon: "report_problem", position: "top" });
      } finally {
        this.loading = false;
      }
    },

    buscar() { this.tornaguiasGet(); },

    async tornaguiaClick() {
      this.tornaguia = this.getTornaguiaBase();
      this.cuadrillaAutoLlenada = false;
      this.tornaguiaCrear = true;
      this.showAddTornaguiaDialog = true;
      await this.obtenerNumeroCorrelativo();
    },

    async tornaguiaCreate() {
      this.loading = true;
      try {
        this.tornaguia.minerales = (this.tornaguia.mineralesSel || []).join(",");
        const response = await this.$api.post("tornaguia", this.tornaguia);
        this.tornaguias.unshift(response.data);
        this.showAddTornaguiaDialog = false;
        this.tornaguia = this.getTornaguiaBase();
        this.cuadrillaAutoLlenada = false;
        this.$q.notify({ color: "positive", message: "Tornaguía guardada correctamente", icon: "check_circle", position: "top" });
      } catch (error) {
        this.$q.notify({ color: "negative", message: error.response?.data?.message || "Error al guardar", icon: "report_problem", position: "top" });
      } finally {
        this.loading = false;
      }
    },

    async tornaguiaUpdate() {
      this.loading = true;
      try {
        this.tornaguia.minerales = (this.tornaguia.mineralesSel || []).join(",");
        await this.$api.put(`tornaguia/${this.tornaguia.id}`, this.tornaguia);
        await this.tornaguiasGet();
        this.showAddTornaguiaDialog = false;
        this.tornaguia = this.getTornaguiaBase();
        this.cuadrillaAutoLlenada = false;
        this.$q.notify({ color: "positive", message: "Tornaguía modificada correctamente", icon: "check_circle", position: "top" });
      } catch (error) {
        this.$q.notify({ color: "negative", message: error.response?.data?.message || "Error al modificar", icon: "report_problem", position: "top" });
      } finally {
        this.loading = false;
      }
    },

    tornaguiaDownload() {
      const data = [{
        columns: [
          { label: "fecha", value: (row) => `${row.fecha || ""} ${row.hora ? row.hora.substring(0, 5) : ""}`.trim() },
          { label: "numero", value: "numero" },
          { label: "yacimiento", value: "yacimiento" },
          { label: "trancaSalida", value: "trancaSalida" },
          { label: "cuadrilla", value: "cuadrilla" },
          { label: "tipoMaterial", value: "tipoMaterial" },
          { label: "minerales", value: "minerales" },
          { label: "peso", value: "peso" },
          { label: "sacos", value: "sacos" },
          { label: "transporte", value: (row) => row.transporte?.placa || "" },
          { label: "empresa", value: (row) => row.empresa?.nombre || "" },
          { label: "contratista", value: (row) => row.contratista?.nombre || "" },
          { label: "user", value: (row) => row.user?.name || "" },
          { label: "conductor", value: (row) => row.driver?.name || "" }
        ],
        content: this.tornaguias
      }];
      xlsx(data, { fileName: "Tornaguia", writeMode: "writeFile", writeOptions: {} });
    },

    abrirVista(item) { window.open(`${process.env.API}tornaguia/vista/${item.id}`, "_blank"); },
    abrirImpresion(item) { window.open(`${process.env.API}tornaguia/print/${item.id}`, "_blank"); },

    ver(tornaguia) {
      this.showAddTornaguiaDialog = true;
      this.tornaguiaCrear = false;
      this.cuadrillaAutoLlenada = false;
      this.tornaguia = {
        ...this.getTornaguiaBase(), ...tornaguia,
        empresa_id: tornaguia.empresa_id ?? tornaguia.empresa?.id ?? null,
        contratista_id: tornaguia.contratista_id ?? tornaguia.contratista?.id ?? null,
        transporte_id: tornaguia.transporte_id ?? tornaguia.transporte?.id ?? null,
        driver_id: tornaguia.driver_id ?? tornaguia.driver?.id ?? null,
        mineralesSel: tornaguia.minerales
          ? tornaguia.minerales.split(",").map((m) => m.trim()).filter(Boolean)
          : []
      };
    }
  }
};
</script>

<style scoped>
/* Filtros */
.filter-label {
  font-size: 11px;
  font-weight: 600;
  color: #757575;
  margin-bottom: 4px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}
.filter-input { border-radius: 8px; }
.buscar-btn { height: 40px; border-radius: 8px; font-weight: 600; letter-spacing: 0.5px; }

/* Tabla card */
.tabla-card {
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

/* Header de la tabla */
.tabla-header {
  background: linear-gradient(135deg, #1565C0 0%, #1976D2 100%);
  min-height: 52px;
}
.excel-btn { border-radius: 6px; opacity: 0.9; }
.excel-btn:hover { opacity: 1; background: rgba(255,255,255,0.15) !important; }
.nueva-btn {
  background: white !important;
  color: #1565C0 !important;
  border-radius: 6px;
  font-weight: 600;
}

/* Filas con hover */
.tornaguia-table :deep(.table-row) {
  transition: background 0.15s ease;
  border-bottom: 1px solid #f5f5f5;
}
.tornaguia-table :deep(.table-row:hover) {
  background: #f0f4ff !important;
}
.tornaguia-table :deep(.table-row:hover .action-btns) {
  opacity: 1;
}
.action-btns {
  opacity: 0.3;
  transition: opacity 0.2s ease;
}

/* Chips de estado */
.estado-chip {
  display: inline-flex;
  align-items: center;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}
.estado-aprobado {
  background: #e8f5e9;
  color: #2e7d32;
}
.estado-pendiente {
  background: #fff3e0;
  color: #e65100;
}

/* Chips de material */
.material-chip {
  display: inline-flex;
  align-items: center;
  padding: 2px 8px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 500;
}
.material-mineral  { background: #efebe9; color: #4e342e; }
.material-embolsado { background: #e3f2fd; color: #0d47a1; }

/* Badges minerales */
.mineral-badge {
  display: inline-block;
  padding: 1px 7px;
  border-radius: 10px;
  font-size: 10px;
  font-weight: 700;
  border: 1.5px solid #5c6bc0;
  color: #3949ab;
  background: #f3f4ff;
}

/* Dialog header */
.dialog-header {
  background: linear-gradient(135deg, #1565C0 0%, #1976D2 100%);
  min-height: 52px;
}

/* Secciones del formulario */
.section-label {
  font-size: 10px;
  font-weight: 700;
  color: #020203;
  letter-spacing: 1px;
  padding: 4px 0 8px 0;
  border-bottom: 2px solid #e3f2fd;
  margin-bottom: 12px;
}
</style>