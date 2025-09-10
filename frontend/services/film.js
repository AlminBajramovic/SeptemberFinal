var FilmService = {
  // ✅ Task 1: Populate the table
  load_film: function(){
    film_table = $('#film-performance tbody');
    film_table.empty();
    RestClient.get('film/performance', (films) => {
      films.forEach((film) => {
        film_table.append(
                          `<tr>
          <td class="text-center">
            <div class="btn-group" role="group">
              <button
                type="button"
                class="btn btn-warning"
                onclick="FilmService.edit_film(${film.id})"
              >
                Edit
              </button>
              <button
                type="button"
                class="btn btn-danger"
                onclick="FilmService.delete_film(${film.id})"
              >
                Delete
              </button>
            </div>
          </td>
          <td>${film.id}</td>
          <td>${film.name}</td>
          <td>${film.total}</td>
            </tr>`
                  );
                });
        })
    },
    // ✅ Task 2: Implement the delete logic
    delete_film: function(film_id) {
        if (
          confirm(
            "Do you want to delete film with the id " + film_id + "?"
          ) == true
        ) {
          RestClient.delete(`film/delete/${film_id}`, function(response){
            toastr.success(response.message);
            FilmService.load_film();
          })
        }
    },
    // ✅ Task 3: a, b, c
edit_film: function(film_id) {
    let editFilm = $('#edit-film-modal');

    // Load film data into modal
    RestClient.get(`film/${film_id}`, (film) => {
        $('#title').val(film.title);
        $('#description').val(film.description);
        $('#release_year').val(film.release_year);

        // Show the modal
        editFilm.modal('show');
    });

    // Bind submit once
    editFilm.off('submit').on('submit', function(e) {
        e.preventDefault();

        let payload = {
            title: $('#title').val(),
            description: $('#description').val(),
            release_year: $('#release_year').val()
        };

        RestClient.put(`film/edit/${film_id}`, JSON.stringify(payload), function() {
            alert('Film updated');  
            editFilm.modal('hide');  // hide modal after saving
        });
    });
}

}
$(function(){
    FilmService.load_film();
})