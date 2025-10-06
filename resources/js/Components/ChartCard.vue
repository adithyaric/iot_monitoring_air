<script setup>
import { Line, Doughnut } from 'vue-chartjs';
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  PointElement,
  LineElement,
  CategoryScale,
  LinearScale,
  TimeScale,
  ArcElement
} from 'chart.js';
import DangerButton from "@/Components/DangerButton.vue";
import {FontAwesomeIcon} from "@fortawesome/vue-fontawesome";
import {faTrash} from "@fortawesome/free-solid-svg-icons";
import {useForm} from "@inertiajs/vue3";
import {onMounted, ref} from "vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
  chartData: {
    type: Object,
    required: true,
  },
  title: {
    type: String,
    required: true,
  },
  id: {
    type: Number,
  }
});

ChartJS.register(Title, Tooltip, Legend, LineElement, CategoryScale, LinearScale, PointElement, TimeScale, ArcElement);
const lastLabel = ref('');
const lastData = ref('');
const tabIdx = ref(0);
const maxGauge = 12500;

const historyData = {
  labels: props.chartData.label,
  datasets: [
    {
      label: props.title,
      backgroundColor: '#f87979',
      borderColor: '#f87979',
      tension: 0.25,
      data: props.chartData.data,
    }
  ]
}
const historyOptions = {
  responsive: true,
  maintainAspectRatio: false,
  height: 400,
  plugins: {
    legend: {
      display: true,
    }
  },
  scales: {
    x: {
      ticks: {
        autoSkip: false,
        callback: function(val, idx, ticks) {
            const label = this.getLabelForValue(val);
            const split = label.split(" ");
            return (idx === 0 || idx === ticks.length-1 ? split : '');
        },
        align: 'center'
      },
      grid: {
        display: true,
      }
    },
    y: {
      type: 'linear',
      position: 'left',
      grid: {
        display: true,
      },
      ticks: {
        stepSize: 100,
      },
      min: 0,
      max: 12500,
    }
  }
}

const gaugeNeedle = {
  id: 'gaugeNeedle',
  afterDatasetsDraw(chart, args, options, cancelable) {
    const { ctx, data } = chart;
    ctx.save();
    const xCenter = chart.getDatasetMeta(0).data[0].x;
    const yCenter = chart.getDatasetMeta(0).data[0].y;
    const outRadius = chart.getDatasetMeta(0).data[0].outerRadius;
    const innerRadius = chart.getDatasetMeta(0).data[0].innerRadius;
    const widthSlice = (outRadius - innerRadius) / 2;
    const radius = 5;
    const angle = Math.PI / 180;
    const needleValue = data.datasets[0].needleValue;
    const dataTotal = data.datasets[0].data.reduce((a,b) => a+b,0);
    const circumference = ((chart.getDatasetMeta(0).data[0].circumference/Math.PI)/data.datasets[0].data[0]) * needleValue;

    ctx.translate(xCenter, yCenter - radius);
    ctx.rotate(Math.PI * (circumference + 1.5));

    ctx.beginPath();
    ctx.strokeStyle = 'black';
    ctx.fillStyle = 'grey';
    ctx.lineWidth = 1;
    ctx.moveTo(0 - radius, 0);
    ctx.lineTo(0, 0 - outRadius);
    ctx.lineTo(0 + radius, 0);
    ctx.closePath();
    ctx.stroke();
    ctx.fill();

    ctx.beginPath();
    ctx.arc(0, 0, radius, 0, angle * 360, false);
    ctx.closePath();
    ctx.fill();

    ctx.restore();
  }
}

const gaugeDigital = {
    id: 'gaugeDigital',
    afterDatasetsDraw(chart, args, options, cancelable) {
        const { ctx, data} = chart;
        ctx.save();

        const xCenter = chart.getDatasetMeta(0).data[0].x;
        const yCenter = chart.getDatasetMeta(0).data[0].y;
        const outRadius = chart.getDatasetMeta(0).data[0].outerRadius;
        const gaugeValue = data.datasets[0].gaugeValue;
        const gaugeText = data.datasets[0].gaugeText;

        ctx.translate(xCenter, yCenter);

        function textLabel(text, x, y, fontSize, textBaseLine, textAlign) {
            ctx.font = `${fontSize}px sans-serif`;
            ctx.fillStyle = '#000000';
            ctx.textBaseline = textBaseLine;
            ctx.textAlign = textAlign;
            ctx.fillText(text, x, y);
        }

        textLabel('0', -outRadius + 30, -5, 16, 'bottom', 'center');
        textLabel(maxGauge, outRadius - 30, -5, 16, 'bottom', 'center');
        textLabel('( ' + gaugeText + ' )', 0, 0, 16, 'bottom', 'center');
        // textLabel('( Last Update )', 0, 0, 16, 'bottom', 'center');
        textLabel(gaugeValue + ' mm', 0, -20, 40, 'bottom', 'center');
        textLabel('', 0, -75, 16, 'bottom', 'center');

        ctx.restore();
        
        function textLabel(text, x, y, fontSize, textBaseLine, textAlign) {
    ctx.font = `${fontSize}px sans-serif`;
    ctx.fillStyle = '#000000';
    ctx.textBaseline = textBaseLine;
    ctx.textAlign = textAlign;
    ctx.fillText(text, x, y);
}

// // Mendapatkan tanggal dan waktu saat ini
// const now = new Date();

// // Format waktu menjadi 'YYYY-MM-DD HH:mm'
// const formattedTime = now.getFullYear() + '-' +
//                       String(now.getMonth() + 1).padStart(2, '0') + '-' +
//                       String(now.getDate()).padStart(2, '0') + ' ' +
//                       String(now.getHours()).padStart(2, '0') + ':' +
//                       String(now.getMinutes()).padStart(2, '0');

// // Contoh penggunaan
// textLabel('0', -outRadius + 30, -5, 16, 'bottom', 'center');
// textLabel(maxGauge, outRadius - 30, -5, 16, 'bottom', 'center');
// // Ganti teks Last Update dengan tanggal dan waktu saat ini
// textLabel(`( ${formattedTime} )`, 0, 0, 16, 'bottom', 'center');
// textLabel(gaugeValue + ' mm', 0, -20, 40, 'bottom', 'center');
// textLabel('', 0, -75, 16, 'bottom', 'center');

// ctx.restore();

    }
}

const gaugeData = {
  labels: ['',''],
  datasets: [
    {
      label: 'Current Data',
      data: [lastData.value, maxGauge - lastData.value],
      backgroundColor: [
          'rgb(4,211,53)',
          'rgb(171,171,171)'
      ],
      circumference: 180,
      rotation: 270,
      cutout: '70%',
      needleValue: lastData.value,
      gaugeValue: lastData.value,
      gaugeText: lastLabel.value,
    }
  ]
};
const gaugeOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false,
    },
    tooltip: {
      enabled: false,
    }
  }
};

const historyChartData = ref(historyData);
const gaugeChartData = ref(gaugeData);

const form = useForm({
    id: props.id,
});

const unassignSensor = (id) => {
    form.delete(route('sensor.unassign', { id: props.id }), {
        preserveScroll: true
    });
};

let getLastProgress = false;
let getChartProgress = false;

onMounted(() => {
    historyChartData.value = historyData;
    setInterval(() => {
        if (getChartProgress) return

        getChartProgress = true;
        axios(route('sensor.data', {'id': props.id})).then((res) => {
            historyChartData.value = {
                labels: res.data.label,
                datasets: [
                    {
                        label: props.title,
                        backgroundColor: '#f87979',
                        borderColor: '#f87979',
                        tension: 0.25,
                        data: res.data.data,
                    }
                ]
            };
            getChartProgress = false;
        });
    }, 10000);

    setInterval(() => {
        if (getLastProgress) return;

        console.log(getLastProgress);
        getLastProgress = true;
        axios(route('sensor.last', {'id': props.id})).then((res) => {
            lastLabel.value = res.data.label;
            lastData.value = res.data.data === 'No Data' ? 0 : res.data.data;

            gaugeChartData.value = {
                labels: ['',''],
                datasets: [
                    {
                        label: 'Current Data',
                        data: [lastData.value, maxGauge - lastData.value],
                        backgroundColor: [
                            'rgb(4,211,53)',
                            'rgb(171,171,171)'
                        ],
                        circumference: 180,
                        rotation: 270,
                        cutout: '70%',
                        needleValue: lastData.value,
                        gaugeValue: lastData.value,
                        gaugeText: lastLabel.value,
                    }
                ]
            }

            getLastProgress = false;
        });
    }, 2500);
});
</script>

<template>
  <div class="group w-full min-h-[35rem] max-h-[27rem] px-4 pt-3 pb-8 bg-white rounded-md shadow-md">
    <div class="flex justify-between">
      <p class="font-bold text-lg">{{ props.title }}</p>
<!--      <DangerButton @click="unassignSensor(form.id)">-->
<!--        <FontAwesomeIcon :icon="faTrash"/>-->
<!--      </DangerButton>-->
    </div>

    <div class="grid grid-cols-2 gap-2 mt-3">
      <PrimaryButton @click="() => tabIdx = 0">Realtime</PrimaryButton>
      <PrimaryButton @click="() => tabIdx = 1">History</PrimaryButton>
    </div>
    <div v-if="tabIdx === 0" class="pt-10 text-center" >
<!--        <p>Last Data: {{ lastData }} ( {{ lastLabel }} )</p>-->
<!--      <div class="chart-container">-->
<!--        <div class="chart-box">-->

      <Doughnut
        :data="gaugeChartData"
        :options="gaugeOptions"
        :plugins="[gaugeDigital]"
      />

<!--        </div>-->
<!--      </div>-->
    </div>
    <div v-if="tabIdx === 1">
      <Line
        :data="historyChartData"
        :options="historyOptions"
        class="w-full h-full px-3 pt-4 pb-8"
        style="height: 400px !important;"
      />
    </div>

<!--    <p>Last Data: {{ lastData }} ( {{ lastLabel }} )</p>-->

  </div>
</template>

<style scoped>

</style>
