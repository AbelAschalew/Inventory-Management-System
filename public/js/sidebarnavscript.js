
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.querySelector('.sidebar');
    const collapseBtn = document.querySelector('.collapse-btn');
    const collapseIcon = document.getElementById('collapse-icon');
  
    // Toggle sidebar collapse
    collapseBtn.addEventListener('click', function () {
      const isCollapsed = sidebar.classList.toggle('collapsed');
  
      // Update icon direction safely
      if (isCollapsed) {
        collapseIcon.classList.replace('fa-chevron-left', 'fa-chevron-right');
      } else {
        collapseIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
      }
  
      localStorage.setItem('sidebarCollapsed', isCollapsed);
    });
  
    // Load saved state
    const savedCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    if (savedCollapsed) {
      sidebar.classList.add('collapsed');
      collapseIcon.classList.replace('fa-chevron-left', 'fa-chevron-right');
    } else {
      collapseIcon.classList.replace('fa-chevron-right', 'fa-chevron-left');
    }
  });