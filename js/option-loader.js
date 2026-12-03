function showLoadingModal(option) {
    const title = document.getElementById("modalTitle");
    const subtitle = document.getElementById("modalSubtitle");

    if (option === 'pos') {
        subtitle.innerHTML = "POINT OF SALE SYSTEM<br>LOADING...";
    } else if (option === 'inventory') {
        subtitle.innerHTML = "INVENTORY SYSTEM<br>LOADING...";
    }

    const modal = new bootstrap.Modal(document.getElementById('loadingModal'));
    modal.show();

    setTimeout(() => {
        if (option === 'pos') {
            window.location.href = "sales-interface.php";
        } else if (option === 'inventory') {
            window.location.href = "inventory-interface.php"; 
        }
    }, 3000); 
}

