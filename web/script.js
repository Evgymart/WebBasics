function loadStudents() {
    const grade = document.getElementById('filterGrade').value;
    const sort = document.getElementById('sortBy').value;
    const searchName = document.getElementById('searchName').value;

    let url = 'students.php?';
    const params = [];
    if (grade) params.push('grade=' + grade);
    if (sort) params.push('sort=' + sort);
    if (searchName) params.push('name=' + encodeURIComponent(searchName));
    url += params.join('&');
    
    fetch(url)
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('studentTable');
            tbody.innerHTML = '';
            
            if (data.error) {
                tbody.innerHTML = '<tr><td colspan="4">' + data.error + '</td></tr>';
                return;
            }
            
            data.forEach(student => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${student.id}</td>
                    <td>${student.name}</td>
                    <td>${student.grade}</td>
                    <td>${student.gpa}</td>
                `;
                tbody.appendChild(row);
            });
        })
        .catch(err => {
            document.getElementById('studentTable').innerHTML = 
                '<tr><td colspan="4">Error loading students</td></tr>';
        });
}

// Load on page load
document.addEventListener('DOMContentLoaded', loadStudents);

// Reload on button click
document.getElementById('reloadBtn').addEventListener('click', loadStudents);

// Reload when select changes
document.getElementById('filterGrade').addEventListener('change', loadStudents);
document.getElementById('sortBy').addEventListener('change', loadStudents);

// Search on enter key
document.getElementById('searchName').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') loadStudents();
});
