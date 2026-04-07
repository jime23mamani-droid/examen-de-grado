<template>
  <q-page class="q-pa-md">

    <!-- ENCABEZADO -->
    <div class="row items-center q-mb-md">
      <q-icon name="assessment" size="32px" color="primary" class="q-mr-sm" />
      <div>
        <div class="text-h5 text-weight-bold">Reportes del Sistema</div>
        <div class="text-caption text-grey-6">Genera y descarga reportes en Excel o PDF</div>
      </div>
    </div>

    <!-- CARD FILTROS -->
    <q-card flat bordered class="q-mb-md">
      <q-card-section>
        <div class="text-subtitle2 text-grey-7 q-mb-md">
          <q-icon name="tune" class="q-mr-xs" /> Filtros de búsqueda
        </div>

        <div class="row q-col-gutter-md">

          <!-- Tipo de reporte -->
          <div class="col-12 col-md-4">
            <q-select
              v-model="filtros.tipo"
              :options="tipos"
              label="Tipo de Reporte"
              outlined dense
              emit-value map-options
              color="primary"
            >
              <template v-slot:prepend>
                <q-icon name="description" color="primary" />
              </template>
              <template v-slot:option="scope">
                <q-item v-bind="scope.itemProps">
                  <q-item-section avatar>
                    <q-icon :name="scope.opt.icon" color="primary" size="20px" />
                  </q-item-section>
                  <q-item-section>
                    <q-item-label>{{ scope.opt.label }}</q-item-label>
                  </q-item-section>
                </q-item>
              </template>
            </q-select>
          </div>

          <!-- Fecha Desde -->
          <div class="col-12 col-md-2">
            <q-input
              v-model="filtros.fechaDesde"
              type="date" label="Fecha Desde"
              outlined dense color="primary"
            >
              <template v-slot:prepend>
                <q-icon name="event" color="primary" />
              </template>
            </q-input>
          </div>

          <!-- Fecha Hasta -->
          <div class="col-12 col-md-2">
            <q-input
              v-model="filtros.fechaHasta"
              type="date" label="Fecha Hasta"
              outlined dense color="primary"
            >
              <template v-slot:prepend>
                <q-icon name="event" color="primary" />
              </template>
            </q-input>
          </div>

          <!-- Formato -->
          <div class="col-12 col-md-2">
            <q-select
              v-model="filtros.formato"
              :options="formatos"
              label="Formato"
              outlined dense
              emit-value map-options
              color="primary"
            >
              <template v-slot:prepend>
                <q-icon :name="filtros.formato === 'xlsx' ? 'table_chart' : 'picture_as_pdf'" :color="filtros.formato === 'xlsx' ? 'green' : 'red'" />
              </template>
            </q-select>
          </div>

          <!-- Botón Generar -->
          <div class="col-12 col-md-2 flex flex-center">
            <q-btn
              label="Generar"
              color="primary"
              icon="download"
              @click="generarReporte"
              :loading="loading"
              class="full-width"
              unelevated
              rounded
              no-caps
            />
          </div>

        </div>
      </q-card-section>
    </q-card>

    <!-- CARDS DE ACCESO RÁPIDO -->
    <div class="text-subtitle2 text-grey-7 q-mb-sm">
      <q-icon name="bolt" class="q-mr-xs" /> Acceso rápido
    </div>
    <div class="row q-col-gutter-md">
      <div
        class="col-12 col-sm-6 col-md-3"
        v-for="tipo in tipos"
        :key="tipo.value"
      >
        <q-card
          flat bordered
          class="reporte-card cursor-pointer"
          :class="{ 'reporte-card--active': filtros.tipo === tipo.value }"
          @click="seleccionarTipo(tipo.value)"
        >
          <q-card-section class="row items-center q-pa-md">
            <q-icon
              :name="tipo.icon"
              size="36px"
              :color="filtros.tipo === tipo.value ? 'white' : 'primary'"
              class="q-mr-md"
            />
            <div>
              <div
                class="text-weight-bold text-body2"
                :class="filtros.tipo === tipo.value ? 'text-white' : 'text-dark'"
              >
                {{ tipo.label }}
              </div>
              <div
                class="text-caption"
                :class="filtros.tipo === tipo.value ? 'text-blue-1' : 'text-grey-6'"
              >
                {{ tipo.descripcion }}
              </div>
            </div>
          </q-card-section>

          <!-- Botones descarga rápida -->
          <q-card-actions class="q-pt-none q-px-md q-pb-sm">
            <q-btn
              flat dense no-caps size="sm"
              icon="table_chart" label="Excel"
              :color="filtros.tipo === tipo.value ? 'white' : 'green'"
              @click.stop="descargarDirecto(tipo.value, 'xlsx')"
            />
            <q-btn
              flat dense no-caps size="sm"
              icon="picture_as_pdf" label="PDF"
              :color="filtros.tipo === tipo.value ? 'white' : 'red'"
              @click.stop="descargarDirecto(tipo.value, 'pdf')"
            />
          </q-card-actions>
        </q-card>
      </div>
    </div>

  </q-page>
</template>

<script>
import moment from "moment";

export default {
  name: 'ReportePage',
  data() {
    return {
      filtros: {
        tipo: "minerales-asociado",
        fechaDesde: moment().subtract(1, 'month').format('YYYY-MM-DD'),
        fechaHasta: moment().format('YYYY-MM-DD'),
        formato: 'xlsx',
      },
      tipos: [
        { label: 'Minerales por Asociado',       value: 'minerales-asociado',        icon: 'diamond',        descripcion: 'Detalle por socio' },
        { label: 'Tornaguías Emitidas',           value: 'tornaguias-emitidas',        icon: 'receipt_long',   descripcion: 'Documentos emitidos' },
        { label: 'Almacenamiento y Tratamiento',  value: 'almacenamiento-tratamiento', icon: 'inventory_2',    descripcion: 'Stock y proceso' },
        { label: 'Entregas a Comercializadoras',  value: 'entregas-comercializadoras', icon: 'local_shipping', descripcion: 'Despachos realizados' },
        { label: 'Vehículos y Choferes',          value: 'vehiculos-choferes',         icon: 'directions_car', descripcion: 'Flota y conductores' },
        { label: 'Producción Mensual',            value: 'produccion-mensual',         icon: 'bar_chart',      descripcion: 'Producción por mes' },
        { label: 'Control Documental',            value: 'control-documental',         icon: 'folder_open',    descripcion: 'Estado de documentos' },
        { label: 'Consolidado Dirección',         value: 'consolidado-direccion',      icon: 'summarize',      descripcion: 'Resumen ejecutivo' },
      ],
      formatos: [
        { label: 'Excel (.xlsx)', value: 'xlsx' },
        { label: 'PDF (.pdf)',    value: 'pdf'  },
      ],
      loading: false,
    };
  },
  methods: {
    seleccionarTipo(value) {
      this.filtros.tipo = value;
    },

    descargarDirecto(tipo, formato) {
      this.filtros.tipo = tipo;
      this.filtros.formato = formato;
      this.generarReporte();
    },

    generarReporte() {
      if (!this.filtros.tipo) {
        this.$q.notify({ type: 'warning', message: 'Seleccione el tipo de reporte' });
        return;
      }
      this.loading = true;
      const params = {
        fechaDesde: this.filtros.fechaDesde,
        fechaHasta: this.filtros.fechaHasta,
        format: this.filtros.formato
      };
      const token = localStorage.getItem('token');
      this.$axios({
        url: `${process.env.API}reportes/${this.filtros.tipo}`,
        method: 'GET',
        params,
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
        },
        responseType: 'blob',
      }).then((res) => {
        const blob = new Blob([res.data]);
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `${this.filtros.tipo}.${this.filtros.formato}`;
        link.click();
        URL.revokeObjectURL(link.href);
        this.$q.notify({ type: 'positive', message: 'Reporte descargado correctamente', icon: 'check_circle' });
      }).catch(() => {
        this.$q.notify({ type: 'negative', message: 'Error al generar el reporte' });
      }).finally(() => {
        this.loading = false;
      });
    }
  }
}
</script>

<style scoped>
.reporte-card {
  transition: all 0.25s ease;
  border-radius: 12px !important;
}
.reporte-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}
.reporte-card--active {
  background: linear-gradient(135deg, #1976D2, #42A5F5);
  border-color: #1976D2 !important;
}
</style>
