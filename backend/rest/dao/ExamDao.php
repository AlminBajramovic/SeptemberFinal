<?php

class ExamDao
{

  private $conn;

  /**
   * constructor of dao class
   */
  public function __construct()
  {
    try {
      /** TODO
       * List parameters such as servername, username, password, schema. Make sure to use appropriate port
       */

      //$dsn = 'mysql:host=db1.ibu.edu.ba;dbname=webfinalmakeup_db_1507;port=3306';
      //$user = "webfinalmup_db_user2";
      //$pass = "webFinMup1507";

      /** TODO
       * Create new connection
       */

      // Open dbeaver, create database. go to file -> open file and choose .sql file. at the top, choose connection "localhost" and schema(database) you just created. click the button below two play buttons.

      $servername='localhost';
      $username='root';
      $password='GasiBever';
      $schema='final-makeup';
      $port=3306;

      /** TODO
       * Create new connection
       */
      $this->conn = new PDO("mysql:host=$servername;dbname=$schema;port=$port", $username, $password);
      $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      echo "Connected successfully";
    } catch (PDOException $e) {
      echo "Connemployees_performance_reportection failed: " . $e->getMessage();
    }
  }


  // custom / helper functions

  public function query($sql, $params = [])
  {

    $result = $this->conn->prepare($sql);
    $result->execute($params);
    return $result;
  }



  public function get_film_by_id($id)
  {

    $sql = "SELECT title, description, release_year FROM film WHERE film_id = :id";
    return $this->query($sql, ['id' => $id])->fetch(PDO::FETCH_ASSOC);
  }



  public function login($data)
  {
    $sql = "SELECT * FROM users WHERE email = :email AND password = :password";
    return $this->query($sql, [
      'email' => $data['email'],
      'password' => $data['password'],
    ])->fetch(PDO::FETCH_ASSOC);
  }

  public function film_performance_report()
  {

    $sql = "SELECT c.category_id as id, c.name as name, COUNT(fc.film_id) as total FROM category c
              LEFT JOIN film_category fc ON c.category_id = fc.category_id
              GROUP BY c.category_id";
    return $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }

  public function delete_film($film_id)
  {
    try {
      $this->query("DELETE FROM film WHERE film_id = :id", ['id' => $film_id]);
      return ["message" => "Film deleted successfully"];
    } catch (PDOException $e) {
      if ($e->getCode() == "23000") { // Foreign key violation
        return ["message" => "Cannot delete film: It has related records."];
      }
      throw $e;
    }
  }

  public function edit_film($film_id, $data)
  {

    $sql = "UPDATE film SET title = :title, description = :description, release_year = :release_year WHERE film_id = :id";
    return $this->query($sql, [
      'title' => $data['title'],
      'description' => $data['description'],
      'release_year' => $data['release_year'],
      'id' => $film_id,
    ]);
  }

  public function get_customers_report()
  {

    $sql = 'SELECT c.customer_id as customer_id, 
                  CONCAT(c.first_name, " ", c.last_name) as customer_full_name,
                  IFNULL(SUM(p.amount),0) as total_amount FROM customer c
            LEFT JOIN payment p ON p.customer_id = c.customer_id
            GROUP BY c.customer_id';
    $data = $this->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    return $data;
  }

  public function get_customer_rental_details($customer_id)
  {

    $sql = "SELECT r.rental_date as rental_date, f.title as film_title, p.amount as amount  FROM rental r
            LEFT JOIN inventory i ON i.inventory_id = r.inventory_id
            LEFT JOIN film f ON f.film_id = i.film_id
            LEFT JOIN customer c ON c.customer_id = r.customer_id
            LEFT JOIN payment p ON p.rental_id = r.rental_id
            WHERE c.customer_id = :id";
    return $this->query($sql, ['id' => $customer_id])->fetchAll(PDO::FETCH_ASSOC);
  }
}
