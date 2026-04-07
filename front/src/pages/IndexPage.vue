<template>
  <q-page>
    <div class="row q-pa-xs">
      <div class="col-12 col-sm-3" v-for="d in datos" :key="d.id">
        <q-card class="q-ma-xs">
          <q-card-section class="q-pa-none">
            <div class="row">
              <div :class="`col-5 q-pr-lg bg-${d.color} q-pa-lg flex flex-center`">
                <q-icon :name="`${d.icon}`" size="80px" color="white" />
              </div>
              <div class="col-7 q-pa-md">
                <div class="text-h6">{{ d.nombre }}</div>
                <div class="text-subtitle2">Cantidad ( {{ d.cantidad }} )</div>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>
      <div class="col-12">
        <q-card>
          <q-card-section class="q-pa-xs">
            <div class="row">
              <div class="col-12 col-sm-4">
                <q-input v-model="fechaIni" label="Fecha Inicial" type="date" dense outlined />
              </div>
              <div class="col-12 col-sm-4">
                <q-input v-model="fechaFin" label="Fecha Final" type="date" dense outlined />
              </div>
              <div class="col-12 col-sm-4 text-right">
                <q-btn label="Buscar" color="primary" @click="tornaguiasGet" no-caps icon="search" :loading="loadingGrafica" />
              </div>
              <div class="col-12">
                <apexchart type="bar" height="350" :options="chartOptions" :series="series"></apexchart>
              </div>
            </div>
          </q-card-section>
        </q-card>
      </div>
    </div>
  </q-page>
</template>

<script>
import moment from "moment";

export default {
  name: `IndexPage`,
  data() {
    return {
      // FIX #2: series como array completo para correcta reactividad
      series: [
        {
          name: 'Cash Flow',
          data: []
        }
      ],
      chartOptions: {
        chart: {
          type: 'bar',
          height: 350
        },
        plotOptions: {
          bar: {
            colors: {
              ranges: [
                {
                  from: -100,
                  to: -46,
                  color: '#F15B46'
                },
                {
                  from: -45,
                  to: 0,
                  color: '#FEB019'
                },
                // FIX #4: rango de color para valores positivos
                {
                  from: 1,
                  to: 100000,
                  color: '#00B746'
                }
              ]
            },
            columnWidth: '80%',
          }
        },
        dataLabels: {
          enabled: false,
        },
        yaxis: {
          title: {
            text: 'Tornaguías',
          },
          labels: {
            formatter: function (y) {
              return y.toFixed(0) + "";
            }
          }
        },
        xaxis: {
          type: 'datetime',
          categories: [],
          labels: {
            rotate: -90
          }
        }
      },
      fechaIni: moment().startOf('month').subtract(1, 'month').format('YYYY-MM-DD'),
      fechaFin: moment().endOf('month').subtract(1, 'month').format('YYYY-MM-DD'),
      // FIX #5: dos flags de loading separados
      loadingTotales: false,
      loadingGrafica: false,
      tornaguias: [],
      datos: [
        {
          id: 1,
          nombre: 'Tornaguias',
          cantidad: 0,
          color: 'info',
          icon: 'o_description'
        },
        {
          id: 2,
          // FIX #1: typo corregido
          nombre: 'Transportes',
          cantidad: 0,
          color: 'warning',
          icon: 'o_directions_bus_filled'
        },
        {
          id: 3,
          nombre: 'Contratistas',
          cantidad: 0,
          color: 'positive',
          icon: 'work_outline'
        },
        {
          id: 4,
          nombre: 'Empresas',
          cantidad: 0,
          color: 'negative',
          icon: 'o_business'
        },
      ]
    }
  },
  created() {
    this.loadingTotales = true
    this.$api.get('totales').then(res => {
      this.datos[0].cantidad = res.data.totalTornaguias
      this.datos[1].cantidad = res.data.totalTrasportes
      this.datos[2].cantidad = res.data.totalContratistas
      this.datos[3].cantidad = res.data.totalEmpresas
    }).finally(() => {
      this.loadingTotales = false
    })
    this.tornaguiasGet()
  },
  methods: {
    tornaguiasGet() {
      this.loadingGrafica = true
      this.$api.get('tornaguiasGet', {
        params: {
          fechaIni: this.fechaIni,
          fechaFin: this.fechaFin
        }
      }).then(res => {
        console.log(res.data)
        const newData = [];
        const newCategories = [];

        res.data.forEach((item) => {
          newData.push(item.total);
          newCategories.push(item.fecha);
        });

        // FIX #2: reemplazar el array completo para que Vue detecte el cambio
        this.series = [{ name: 'Cash Flow', data: newData }];
        this.chartOptions = {
          ...this.chartOptions,
          xaxis: {
            ...this.chartOptions.xaxis,
            categories: newCategories
          }
        };
      }).finally(() => {
        this.loadingGrafica = false
      })
    }
  }
}
</script>