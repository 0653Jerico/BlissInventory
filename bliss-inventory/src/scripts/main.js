// This file contains the JavaScript code for the website. It handles fetching product prices from the database and updating the HTML content.

let allProducts = []; // Store all products for searching

document.addEventListener('DOMContentLoaded', () => {
    fetchProducts();
    setupFormHandler();
    setupModal();
    setupSearch();
});

function setupSearch() {
    const searchBar = document.getElementById('search-bar');
    let searchTimeout;
    
    searchBar.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        const query = e.target.value.trim();
        
        // Debounce the search to avoid excessive filtering
        searchTimeout = setTimeout(() => {
            if (query === '') {
                // If search is empty, show all products
                displayProducts(allProducts, document.getElementById('product-list'));
            } else {
                // Filter products based on search query
                const filteredProducts = allProducts.filter(product =>
                    product.name.toLowerCase().includes(query.toLowerCase())
                );
                displayProducts(filteredProducts, document.getElementById('product-list'));
            }
        }, 300);
    });
}

function setupModal() {
    const modal = document.getElementById('add-product-modal');
    const editModal = document.getElementById('edit-product-modal');
    const addProductBtn = document.getElementById('add-product-btn');
    const closeBtn = document.querySelector('.close');
    const closeEditBtn = document.querySelector('.close-edit');
    
    // Open add modal when "Add Product" button is clicked
    addProductBtn.addEventListener('click', () => {
        modal.classList.add('show');
    });
    
    // Close add modal when close button is clicked
    closeBtn.addEventListener('click', () => {
        modal.classList.remove('show');
        document.getElementById('form-message').style.display = 'none';
    });
    
    // Close edit modal when close button is clicked
    closeEditBtn.addEventListener('click', () => {
        editModal.classList.remove('show');
        document.getElementById('edit-form-message').style.display = 'none';
    });
    
    // Close modals when clicking outside the modal content
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            modal.classList.remove('show');
            document.getElementById('form-message').style.display = 'none';
        }
        if (event.target === editModal) {
            editModal.classList.remove('show');
            document.getElementById('edit-form-message').style.display = 'none';
        }
    });
}

function setupFormHandler() {
    const form = document.getElementById('product-form');
    const formMessage = document.getElementById('form-message');
    const editForm = document.getElementById('edit-product-form');
    const editFormMessage = document.getElementById('edit-form-message');
    
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const productName = document.getElementById('product-name').value.trim();
        const productPrice = document.getElementById('product-price').value.trim();
        const productQuantity = document.getElementById('product-quantity').value.trim();
        
        if (!productName || !productPrice || !productQuantity) {
            showMessage('Please fill in all fields', 'error', formMessage);
            return;
        }
        
        addProduct(productName, productPrice, productQuantity, form, formMessage);
    });
    
    editForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const productId = document.getElementById('edit-product-id').value;
        const productName = document.getElementById('edit-product-name').value.trim();
        const productPrice = document.getElementById('edit-product-price').value.trim();
        const productQuantity = document.getElementById('edit-product-quantity').value.trim();
        
        if (!productName || !productPrice || !productQuantity) {
            showMessage('Please fill in all fields', 'error', editFormMessage);
            return;
        }
        
        updateProduct(productId, productName, productPrice, productQuantity, editForm, editFormMessage);
    });
}

function addProduct(name, price, quantity, form, messageElement) {
    const formData = new FormData();
    formData.append('name', name);
    formData.append('price', price);
    formData.append('quantity', quantity);
    
    fetch('../api/add-product.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showMessage('Product added successfully!', 'success', messageElement);
            form.reset();
            // Refresh the product list after a short delay
            setTimeout(() => {
                fetchProducts();
                document.getElementById('add-product-modal').classList.remove('show');
                document.getElementById('search-bar').value = ''; // Clear search bar
                messageElement.style.display = 'none';
            }, 1500);
        } else {
            showMessage(data.error || 'Failed to add product', 'error', messageElement);
        }
    })
    .catch(error => {
        console.error('Error adding product:', error);
        showMessage('Error adding product to database', 'error', messageElement);
    });
}

function showMessage(message, type, messageElement) {
    messageElement.textContent = message;
    messageElement.className = type;
    messageElement.style.display = 'block';
}

function fetchProducts() {
    const productContainer = document.getElementById('product-list');
    
    // Fetch products from the PHP backend
    fetch('../api/get-products.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.data) {
                allProducts = data.data; // Store all products for searching
                displayProducts(data.data, productContainer);
            } else {
                productContainer.innerHTML = '<p>Error loading products.</p>';
            }
        })
        .catch(error => {
            console.error('Error fetching products:', error);
            productContainer.innerHTML = '<p>Failed to load products from database.</p>';
        });
}

function displayProducts(products, container) {
    container.innerHTML = ''; // Clear existing content
    
    const h2 = document.createElement('h2');
    h2.textContent = 'Available Products';
    container.appendChild(h2);
    
    // Single document click listener for all products
    const handleDocumentClick = (e) => {
        const allMenus = document.querySelectorAll('.product-menu');
        allMenus.forEach(menu => {
            if (!menu.parentElement.contains(e.target)) {
                menu.classList.remove('show');
            }
        });
    };
    
    // Remove previous listener if it exists
    document.removeEventListener('click', handleDocumentClick);
    
    products.forEach(product => {
        const productElement = document.createElement('div');
        productElement.classList.add('product');
        
        const formattedPrice = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP'
        }).format(product.price);
        
        // Product header with menu button
        const headerDiv = document.createElement('div');
        headerDiv.classList.add('product-header');
        
        const infoDiv = document.createElement('div');
        infoDiv.classList.add('product-info');
        infoDiv.innerHTML = `<h2>${product.name}</h2><p>Price: ${formattedPrice}</p><p>Quantity: ${product.quantity}</p>`;
        
        const menuButton = document.createElement('button');
        menuButton.classList.add('btn-menu');
        menuButton.textContent = '⋮';
        menuButton.type = 'button';
        
        headerDiv.appendChild(infoDiv);
        headerDiv.appendChild(menuButton);
        productElement.appendChild(headerDiv);
        
        // Product menu (hidden by default)
        const menu = document.createElement('div');
        menu.classList.add('product-menu');
        
        const editButton = document.createElement('button');
        editButton.classList.add('btn-edit');
        editButton.textContent = 'Edit';
        editButton.type = 'button';
        editButton.addEventListener('click', (e) => {
            e.stopPropagation();
            openEditModal(product.id, product.name, product.price, product.quantity);
            menu.classList.remove('show');
        });
        
        const deleteButton = document.createElement('button');
        deleteButton.classList.add('btn-delete');
        deleteButton.textContent = 'Delete';
        deleteButton.type = 'button';
        deleteButton.addEventListener('click', (e) => {
            e.stopPropagation();
            deleteProduct(product.id, product.name);
            menu.classList.remove('show');
        });
        
        menu.appendChild(editButton);
        menu.appendChild(deleteButton);
        productElement.appendChild(menu);
        
        // Toggle menu on button click
        menuButton.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('show');
        });
        
        container.appendChild(productElement);
    });
    
    // Add single document click listener after all products are created
    document.addEventListener('click', handleDocumentClick);
}

function deleteProduct(productId, productName) {
    console.log('Deleting product:', { productId, productName });
    
    // Confirmation dialog
    if (!confirm(`Are you sure you want to delete "${productName}"? This action cannot be undone.`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('id', productId);
    
    console.log('Sending delete request with ID:', productId);
    
    fetch('../api/delete-product.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json().then(data => ({status: response.status, data: data})))
    .then(({status, data}) => {
        console.log('Delete response:', { status, data });
        if (status === 200 && data.success) {
            // Refresh the product list
            fetchProducts();
            // Clear search bar
            document.getElementById('search-bar').value = '';
        } else {
            alert('Error deleting product: ' + (data.error || 'Unknown error'));
            console.error('Delete error response:', data);
        }
    })
    .catch(error => {
        console.error('Error deleting product:', error);
        alert('Error deleting product from database');
    });
}

function openEditModal(productId, productName, productPrice, productQuantity) {
    const editModal = document.getElementById('edit-product-modal');
    document.getElementById('edit-product-id').value = productId;
    document.getElementById('edit-product-name').value = productName;
    document.getElementById('edit-product-price').value = productPrice;
    document.getElementById('edit-product-quantity').value = productQuantity;
    document.getElementById('edit-form-message').style.display = 'none';
    editModal.classList.add('show');
}

function updateProduct(productId, productName, productPrice, productQuantity, form, messageElement) {
    const formData = new FormData();
    formData.append('id', productId);
    formData.append('name', productName);
    formData.append('price', productPrice);
    formData.append('quantity', productQuantity);
    
    fetch('../api/update-product.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json().then(data => ({status: response.status, data: data})))
    .then(({status, data}) => {
        if (status === 200 && data.success) {
            showMessage('Product updated successfully!', 'success', messageElement);
            form.reset();
            // Refresh the product list after a short delay
            setTimeout(() => {
                fetchProducts();
                document.getElementById('edit-product-modal').classList.remove('show');
                document.getElementById('search-bar').value = '';
                messageElement.style.display = 'none';
            }, 1500);
        } else {
            showMessage(data.error || 'Failed to update product', 'error', messageElement);
            console.error('Update error response:', data);
        }
    })
    .catch(error => {
        console.error('Error updating product:', error);
        showMessage('Error updating product in database', 'error', messageElement);
    });
}