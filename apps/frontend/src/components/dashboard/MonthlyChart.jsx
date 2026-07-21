import { BarElement, CategoryScale, Chart as ChartJS, Legend, LinearScale, Title, Tooltip } from 'chart.js'
import { Bar } from 'react-chartjs-2'

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend)

export default function MonthlyChart({ title, data, backgroundColor = 'rgba(13, 110, 253, 0.7)' }) {
  const labels = data.map((d) => {
    const date = new Date(d.year, d.month - 1)
    return date.toLocaleString('default', { month: 'short', year: 'numeric' })
  })

  const chartData = {
    labels,
    datasets: [
      {
        label: title,
        data: data.map((d) => parseFloat(d.total)),
        backgroundColor,
        borderColor: backgroundColor.replace('0.7', '1'),
        borderWidth: 1,
      },
    ],
  }

  const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      title: { display: true, text: title },
    },
    scales: {
      y: {
        beginAtZero: true,
      },
    },
  }

  return (
    <div style={{ height: 300 }}>
      <Bar data={chartData} options={options} />
    </div>
  )
}
