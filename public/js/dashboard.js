
const hamburger = document.querySelector("#toggle-btn");

hamburger.addEventListener("click", function () {
  document.querySelector("#sidebar").classList.toggle("expand");
});


function confirmDelete(event) {
        event.preventDefault(); // stop auto-submit first

        if (confirm("Are you sure you want to delete this user?")) {
            event.target.submit(); // actually submit form
        }
    }


  // graph

   const paymentTrendChart = new Chart(document.getElementById('paymentTrendChart'), {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      datasets: [{
        label: '₦ Payments',
        data: [30000, 45000, 40000, 60000, 70000, 65000],
        borderColor: '#198754',
        tension: 0.4,
        fill: false
      }]
    },
    options: { responsive: true }
  });

// const topDriversChart = new Chart(document.getElementById('topDriversChart'), {
//     type: 'bar',
//     data: {
//       labels: ['John', 'Bala', 'Ngozi', 'Ayo', 'Fatima'],
//       datasets: [{
//         label: '₦ Total Paid',
//         data: [90000, 85000, 82000, 78000, 77000],
//         backgroundColor: '#28a745'
//       }]
//     }
//   });
          const performanceChart = new Chart(document.getElementById  ('performanceChart'), {
    type: 'radar',
    data: {
      labels: ['Timeliness', 'Cleanliness', 'Complaints', 'Safety', 'Compliance'],
      datasets: [{
        label: 'Performance Score',
        data: [80, 90, 70, 85, 75],
        backgroundColor: 'rgba(40,167,69,0.4)',
        borderColor: '#198754',
        pointBackgroundColor: '#198754'
      }]
    }
  });

