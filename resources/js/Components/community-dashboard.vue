<template>
    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg mb-8">
      <div class="p-6">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-lg font-medium text-gray-900">Top Comunidades</h3>
          <span class="text-sm text-gray-500">Últimos 30 días</span>
        </div>

        <div class="flex gap-6">
          <!-- Lista de comunidades - 60% -->
          <div class="flex-1">
            <div v-if="topCommunities.length === 0" class="text-center py-8">
              <div class="text-gray-400">
                <svg class="mx-auto h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                  </path>
                </svg>
                <p class="mt-2">No hay comunidades disponibles</p>
              </div>
            </div>
            <div v-else class="space-y-4">
              <div v-for="(community, index) in topCommunities" :key="community.id"
                class="group relative rounded-lg border border-gray-200 hover:border-purple-200 transition-all duration-300">
                <div class="absolute -left-3 top-1/2 -translate-y-1/2">
                  <div class="w-6 h-6 flex items-center justify-center rounded-full bg-purple-100 text-purple-600 font-medium text-sm">
                    {{ index + 1 }}
                  </div>
                </div>

                <div class="p-4 pl-6">
                  <div class="flex items-center justify-between">
                    <div class="flex-1">
                      <div class="flex items-center">
                        <img v-if="community.logo_path" :src="community.logo_path"
                          class="w-8 h-8 rounded-full mr-3" :alt="community.name">
                        <div v-else
                          class="w-8 h-8 rounded-full mr-3 bg-purple-100 flex items-center justify-center text-purple-600 font-medium">
                          {{ community.name[0] }}
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 group-hover:text-purple-600 transition-colors">
                            {{ community.name }}
                          </h4>
                          <div class="flex items-center gap-3 mt-1 text-sm text-gray-500">
                            <span class="flex items-center">
                              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                                </path>
                              </svg>
                              {{ community.news_count }} publicaciones
                            </span>
                            <span class="flex items-center">
                              <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5">
                                </path>
                              </svg>
                              {{ community.reactions_count }} reacciones
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="text-right">
                      <div class="text-sm font-medium text-purple-600">
                        {{ community.engagement_rate }}% engagement
                      </div>
                      <div class="mt-1 text-xs text-gray-500">
                        {{ (community.reactions_count / community.news_count).toFixed(1) }}
                        reacciones/post
                      </div>
                    </div>
                  </div>

                  <div class="mt-3 pt-3 border-t border-gray-100">
                    <div class="w-full bg-gray-100 rounded-full h-1.5">
                      <div class="bg-purple-600 h-1.5 rounded-full"
                        :style="{ width: Math.min(community.engagement_rate, 100) + '%' }">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Gráfico circular - 40% -->
          <div class="w-2/5">
            <div class="bg-gray-50 rounded-lg p-4 h-full">
              <h4 class="text-sm font-medium text-gray-700 mb-4">Distribución de Publicaciones</h4>
              <div class="h-64">
                <canvas ref="pieChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>

<script>
import Chart from 'chart.js/auto';

export default {
  name: 'CommunityDashboard',
  props: {
    topCommunities: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      chart: null
    }
  },
  mounted() {
    if (this.topCommunities.length > 0) {
      this.createChart();
    }
  },
  methods: {
    createChart() {
      const ctx = this.$refs.pieChart.getContext('2d');

      const chartData = {
        labels: this.topCommunities.map(c => c.name),
        datasets: [{
          data: this.topCommunities.map(c => c.news_count),
          backgroundColor: [
            '#8B5CF6',
            '#A78BFA',
            '#C4B5FD',
            '#DDD6FE',
            '#EDE9FE'
          ],
          borderWidth: 0
        }]
      };

      if (this.chart) {
        this.chart.destroy();
      }

      this.chart = new Chart(ctx, {
        type: 'pie',
        data: chartData,
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom',
              labels: {
                padding: 20,
                usePointStyle: true
              }
            },
            tooltip: {
              backgroundColor: '#ffffff',
              titleColor: '#1F2937',
              bodyColor: '#1F2937',
              borderColor: '#E5E7EB',
              borderWidth: 1,
              padding: 12,
              displayColors: true,
              callbacks: {
                label(context) {
                  const value = context.raw;
                  const total = context.dataset.data.reduce((acc, curr) => acc + curr, 0);
                  const percentage = ((value / total) * 100).toFixed(1);
                  return ` ${context.label}: ${value} (${percentage}%)`;
                }
              }
            }
          }
        }
      });
    }
  },
  watch: {
    topCommunities: {
      deep: true,
      handler(newVal) {
        if (newVal.length > 0) {
          this.$nextTick(() => {
            this.createChart();
          });
        }
      }
    }
  },
  beforeDestroy() {
    if (this.chart) {
      this.chart.destroy();
    }
  }
}
</script>
