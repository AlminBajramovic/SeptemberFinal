var CustomerService = {
// ✅ Task 1: Populate the table
  load_customers: function(){
    table_customers = $('#customer-details tbody');
    table_customers.empty();
    RestClient.get('customers/report', (customers) => {
       customers.forEach(customer => {
       table_customers.append(`         
        <tr>
          <td class="text-center"> ${customer.details}</td>
          <td>${customer.customer_full_name}</td>
          <td>1${customer.total_amount}</td>
        </tr>                       
        `);
      }); 
      // paginated table 
      if (!$.fn.DataTable.isDataTable("#customer-details")) {
                $("#customer-details").DataTable();
            }
    });
  },
// ✅ Task 2: a, b
  load_details: function(button){
    id = $(button).data('bs-id');
    table = $('#customer-details-modal tbody');
    table.empty();  
    RestClient.get(`rentals/customer/${id}`, (customer) => {  
       customer.forEach(data => {
        table.append(`
        <tr>
          <td>${data.rental_date}</td>
          <td>${data.film_title}</td>
          <td>${data.amount}</td>
        </tr>
        `)
      });
    });
  }

}

$(function(){
    CustomerService.load_customers();
    CustomerService.load_details(this);
})
