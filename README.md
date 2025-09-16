# SuperList - WhatsApp Order Application

SuperList is a simple, single-page web application that allows users to browse a product list, add items to a cart, and generate a pre-filled WhatsApp message to place an order. This application is designed to be a lightweight tool for businesses to share their product catalog with customers and streamline the ordering process.

## Features

* **Product Catalog**: Displays a list of products with their names, manufacturers, prices, stock, and other relevant details.
* **Live Search**: Users can quickly find products by searching for their name, manufacturer, or schedule. The search results update in real-time as the user types.
* **Shopping Cart**: Customers can add products to a cart. The cart dynamically updates to show the total number of items and the total cost.
* **WhatsApp Integration**: The core feature of the application is the ability to generate a formatted order summary and open a WhatsApp chat with the supplier's number.
* **User Details Form**: The application includes a form for the user (e.g., a pharmacist) to enter their business name and contact information. This information is then included in the WhatsApp order message.
* **Responsive Design**: The interface is designed to be usable on both desktop and mobile devices.

## Technologies Used

* **HTML**: Provides the structure and content of the web page.
* **CSS**: Styles the application, including the layout, colors, and responsive design elements.
* **JavaScript**: Manages the application's interactive functionality, such as searching, adding items to the cart, updating the UI, and generating the WhatsApp message.
* **PHP**: A simple backend script (`products.php`) is included as a demo to show how the product data could be served as a JSON endpoint.

## Project Structure

* `index.html`: The main HTML file that contains the application's user interface.
* `style.css`: The stylesheet for the application.
* `script.js`: The primary JavaScript file that handles all the client-side logic.
* `products.php`: An optional PHP script demonstrating a simple JSON API for fetching product data. This can be replaced by a static JSON file or a more complex backend.
* `assets/`: A folder containing images and icons used in the application.

## How It Works

1.  **Rendering Products**: When the page loads, `script.js` uses a hardcoded `sampleProducts` array to render the product list on the page. In a production environment, this data would typically be fetched from a server, as shown in the example `products.php` file.
2.  **Searching**: The `searchInput` element has an `input` event listener that filters the `sampleProducts` array based on the user's query and re-renders the filtered list.
3.  **Cart Management**:
    * Clicking an "Add to Cart" button triggers the `addToCart` function.
    * This function adds the selected product to the `cart` array or increments the quantity if it's already in the cart.
    * The `updateCartUI` function is then called to refresh the cart status display and the sidebar with the updated cart contents.
4.  **Placing an Order**:
    * When the user clicks the "Send" or "Checkout" button, the `sendOrder` function is executed.
    * This function first validates that the business name and contact number have been entered.
    * It then constructs a URL for WhatsApp, encoding the order details (item names, quantities, and total cost) into a message string.
    * Finally, it opens a new browser window or tab with the generated WhatsApp URL, allowing the user to send the pre-filled message.

## Setup and Installation

1.  Clone or download the project files.
2.  Place all the files (`index.html`, `style.css`, `script.js`, and the `assets` folder) in a web server directory.
3.  Open `index.html` in your web browser.

No special server-side setup is required to run the frontend part of this application, as it uses in-memory data. If you want to use the `products.php` script, you will need a server environment with PHP installed (like XAMPP or a similar stack).

## Customization

* **Product Data**: Modify the `sampleProducts` array in `script.js` to include your own products.
* **WhatsApp Number**: Update the `waNumber` variable in `script.js` with your business WhatsApp number.
* **Styling**: Customize the application's appearance by editing `style.css`.
* **Business Details**: Change the business name and other details in the `header` section of `index.html`.
