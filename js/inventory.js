let stockChartInstance = null;
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.tab');
    const tabContents = [
        document.getElementById('inventory-tab'),
        document.getElementById('bundles-tab'),
        document.getElementById('summary-tab')
    ];

    const alertList = document.getElementById('alertList');
    const chartCanvas = document.getElementById('stockChart');
    const inventoryTab = document.getElementById('inventory-tab');

    //tab switch
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function () {
            tabContents.forEach(content => content.style.display = 'none');
            tabContents[index].style.display = 'block';
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            toggleReportCard();

            if (tabContents[index].id === 'bundles-tab') {
                loadBundles();
            }
        });
    });


    function toggleReportCard() {
        const isVisible = inventoryTab && inventoryTab.style.display !== 'none';
        if (!isVisible) {
            alertList.style.display = 'none';
            chartCanvas.style.display = 'block';
            renderChart();
        } else {
            alertList.style.display = 'block';
            chartCanvas.style.display = 'none';
        }
    }

    function renderChart() {
        const ctx = chartCanvas.getContext('2d');

        //destroy chart para di magduplicate
        if (stockChartInstance) {
            stockChartInstance.destroy();
        }

        stockChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Low Stock', 'Out of Stock'],
                datasets: [{
                    label: 'Products',
                    data: [stockCounts.lowStock, stockCounts.outOfStock],
                    backgroundColor: ['orange', 'red']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Stock Alerts Summary' }
                }
            }
        });
    }


    //bootstrap modal default na pang open
    function openModal(id) {
        const modalElement = document.getElementById(id);
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        } else {
            console.error(`Modal with ID "${id}" not found.`);
        }
    }

    function registerModalOpener(buttonSelector, modalId) {
        const btn = document.querySelector(buttonSelector);
        if (btn) {
            btn.addEventListener('click', () => openModal(modalId));
        }
    }

    //modal triggers
    registerModalOpener('.add-product-btn', 'addProductModal');
    registerModalOpener('.add-bundle-btn', 'bundleModal');
    registerModalOpener('.add-item-btn', 'addItemModal');
    registerModalOpener('.delete-item-btn', 'deleteItemModal');

    //add bundle with functions
    window.openAddBundleModal = function () {
        document.getElementById("bundleForm").reset();
        document.getElementById("bundle_id").value = '';
        populateProductOptions();
        openModal('bundleModal');
    };

    //add product preview inserted image
    document.getElementById('prod_img').addEventListener('change', function (e) {
        const file = e.target.files[0];

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();

            reader.onload = function (event) {
                const preview = document.getElementById('imagePreview');
                preview.src = event.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(file);
        } else {
            const preview = document.getElementById('imagePreview');
            preview.style.display = 'none';
        }
    });


    //edit product
    document.querySelector('tbody')?.addEventListener('click', function (e) {
        if (e.target.classList.contains('edit-btn')) {
            const row = e.target.closest('tr');
    
            document.getElementById('editId').value = row.children[0].innerText;
            document.getElementById('editName').value = row.children[2].innerText;
            document.getElementById('editPrice').value = row.children[3].innerText;
            document.getElementById('editQty').value = row.children[4].innerText;
            document.getElementById('editBrand').value = row.children[5].innerText;
            document.getElementById('editStatus').value = row.children[6].innerText;
            document.getElementById('editCategory').value = row.children[7].innerText;
    
            const imgElement = row.children[1].querySelector('img');
            const existingImgPath = imgElement ? imgElement.getAttribute('src') : '';
    
            document.getElementById('existingImg').value = existingImgPath;
    
            const preview = document.getElementById('editImgPreview');
            if (preview) {
                preview.src = existingImgPath || '';
                preview.style.display = existingImgPath ? 'block' : 'none';
            }
    
            document.getElementById('editImg').value = '';
    
            openModal('editProductModal');
        }
    });
    
    




    document.querySelector('tbody')?.addEventListener('click', function (e) {
        if (e.target.classList.contains('delete-btn')) {
            const prodId = e.target.getAttribute('data-id');
            if (!confirm("Are you sure you want to delete this product?")) return;
    
            fetch('delete-product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: prodId })
            })
            .then(res => res.json())
            .then(resp => {
                if (resp.success) {
                    alert('Product deleted successfully.');
                    location.reload();
                } else {
                    alert('Failed to delete product.');
                }
            })
            .catch(err => {
                console.error('Error deleting product:', err);
            });
        }
    });    

    //bundle card dynamic add
    window.addNewBundleCard = function (bundleInfo) {
        const bundlesGrid = document.querySelector('.bundles-grid');
        if (!bundlesGrid) return;

        const newBundleCard = document.createElement('div');
        newBundleCard.classList.add('bundle-card');
        newBundleCard.innerHTML = `
            <div class="bundle-image" style="background-image: url(${bundleInfo.imageUrl});">
                <div class="bundle-radio">
                    <input type="radio" name="bundle" id="${bundleInfo.id}" />
                </div>
            </div>
            <div class="bundle-label">${bundleInfo.name}</div>
        `;
        bundlesGrid.appendChild(newBundleCard);
    };

    document.querySelectorAll('input[type="radio"]').forEach(radio => {
        radio.addEventListener('click', function (event) {
            event.stopPropagation();
        });
    });

    window.saveBundle = function () {
        const data = {
            id: document.getElementById("bundle_id").value,
            name: document.getElementById("bundle_name").value,
            discount: document.getElementById("bundle_discount").value,
            products: Array.from(document.getElementById("bundle_products").selectedOptions).map(o => o.value)
        };

        fetch('save-bundle.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
            .then(res => res.json())
            .then(resp => {
                if (resp.success) {
                    alert("Bundle saved!");
                    location.reload();
                } else {
                    alert("Error saving bundle.");
                }
            })
            .catch(error => {
                console.error('Error saving bundle:', error);
            });
    };

    window.confirmSubmit = function () {
        return confirm("Are you sure you want to save these changes?");
    };

    function loadBundles() {
        fetch('/html/inventory-bundle.php?action=get_bundles')
            .then(res => res.json())
            .then(data => {
                const grid = document.getElementById('bundleGrid');
                grid.innerHTML = '';
    
                if (data.length === 0) {
                    grid.innerHTML = '<p>No bundles available.</p>';
                    return;
                }
    
                data.forEach(bundle => {
                    const bundleDiv = document.createElement('div');
                    bundleDiv.className = 'card p-3 shadow-sm';
                
                    const itemList = bundle.items.map(item =>
                        `<li>${item.prod_name} x${item.qty}</li>`
                    ).join('');
                
                    bundleDiv.innerHTML = `
                        <h5>${bundle.bundle_name}</h5>
                        <p><strong>ID:</strong> ${bundle.bundle_id}</p>
                        <p><strong>Discount:</strong> ${bundle.bundle_discount}%</p>
                        <ul>${itemList}</ul>
                        <small>Status: ${bundle.bundle_status}</small>
                        <div class="mt-2 d-flex justify-content-between">
                            <button class="btn btn-sm btn-outline-primary" onclick="editBundle(${bundle.bundle_id})">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteBundle(${bundle.bundle_id})">Delete</button>
                        </div>
                    `;
                
                    grid.appendChild(bundleDiv);
                });                
            })
            .catch(err => {
                console.error('Failed to load bundles:', err);
                document.getElementById('bundleGrid').innerHTML = '<p>Error loading bundles.</p>';
            });
    }

    window.editBundle = function (bundleId) {
        fetch(`/html/inventory-bundle.php?action=get_bundles`)
            .then(res => res.json())
            .then(bundles => {
                const bundle = bundles.find(b => b.bundle_id == bundleId);
                if (!bundle) return alert("Bundle not found.");
    
                document.getElementById("bundle_id").value = bundle.bundle_id;
                document.getElementById("bundle_name").value = bundle.bundle_name;
                document.getElementById("bundle_discount").value = bundle.bundle_discount;
    
                populateProductOptions().then(() => {
                    const select = document.getElementById("bundle_products");
                    const selectedIds = bundle.items.map(i => i.prod_id);
                    Array.from(select.options).forEach(opt => {
                        opt.selected = selectedIds.includes(opt.value);
                    });
    
                    openModal('bundleModal');
                });
            });
    };
    
    function populateProductOptions() {
        return fetch('inventory-getproducts.php')
            .then(res => res.json())
            .then(products => {
                const select = document.getElementById("bundle_products");
                select.innerHTML = '';
    
                products.forEach(p => {
                    const option = document.createElement('option');
                    option.value = p.prod_id;
                    option.textContent = `${p.prod_name} (ID: ${p.prod_id})`;
                    select.appendChild(option);
                });
            });
    }   
    
    window.deleteBundle = function (bundleId) {
        if (!confirm("Are you sure you want to delete this bundle?")) return;
    
        fetch('/html/delete-bundle.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: bundleId })
        })
        .then(res => res.json())
        .then(resp => {
            if (resp.success) {
                alert("Bundle deleted.");
                loadBundles();
            } else {
                alert("Failed to delete bundle.");
            }
        })
        .catch(err => {
            console.error('Error deleting bundle:', err);
        });
    };    

    function openBundlesTab() {
        document.getElementById('bundles-tab').style.display = 'block';
        loadBundles();
    }


    toggleReportCard();
});
