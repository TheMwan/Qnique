// Close modal if clicked outside
window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  }

  function openNav() {
    document.getElementById("mySidenav").style.width = "250px";
    document.getElementById("main").style.marginLeft = "250px";
  }

  function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    document.getElementById("main").style.marginLeft = "0";
  }


  function loadProducts(category_id) {
    if (category_id === "") {
        document.getElementById("products").innerHTML = "<option value=''>-- Select Product --</option>";
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "php/get_products.php?category_id=" + category_id, true);
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById("products").innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}


function openNav() {
    document.getElementById("mySidenav").style.width = "250px";
    document.getElementById("main").style.marginLeft = "250px";
  }

  function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    document.getElementById("main").style.marginLeft = "0";
  }


  const form = document.getElementById('filterForm');
  form.addEventListener('change', function(event) {
      const formData = new FormData(form);
      const queryString = new URLSearchParams(formData).toString();

      // ส่งข้อมูลผ่าน AJAX
      fetch('product.php?' + queryString)
          .then(response => response.text())
          .then(data => {
              // แสดงข้อมูลในตารางใหม่
              document.getElementById('productTable').innerHTML = data;
          });
  });


  function showEditPopup(id, name, category, unit, size, quantity, branch) {
    // กรอกข้อมูลลงในฟอร์ม
    document.getElementById('edit_product_id').value = id;
    document.getElementById('edit_product_name').value = name;
    document.getElementById('edit_category_name').value = category;
    document.getElementById('edit_unit').value = unit;
    document.getElementById('edit_size').value = size;
    document.getElementById('edit_quantity').value = quantity;
    document.getElementById('edit_branch_name').value = branch;

    // แสดง Popup
    document.getElementById('editModal').style.display = 'block';
    document.getElementById('overlay').style.display = 'block';
}

function hideEditPopup() {
    document.getElementById('editModal').style.display = 'none';
    document.getElementById('overlay').style.display = 'none';
}

