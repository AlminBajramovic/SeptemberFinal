<?php
require_once __DIR__ . "/../dao/ExamDao.php";

class ExamService
{
    protected $dao;

    public function __construct()
    {
        $this->dao = new ExamDao();
    }

    public function login($data)
    {
        return $this->dao->login($data);
    }

    public function film_performance_report()
    {
        return $this->dao->film_performance_report();
    }

    public function delete_film($film_id)
    {
        return $this->dao->delete_film($film_id);
    }

    public function edit_film($film_id, $data)
    {
        return $this->dao->edit_film($film_id, $data);
    }

    public function get_customers_report()
    {
        $data =  $this->dao->get_customers_report();
        foreach ($data as &$row) {
            $id = $row['customer_id'];
            $row['details'] = ' <button type="button" onClick="CustomerService.load_details(this)"class="btn btn-success" data-bs-toggle="modal" data-bs-target="#customer-details-modal" data-bs-id="' . $id . '"> Details </button>';
        }
        return $data;
    }

    public function get_customer_rental_details($customer_id)
    {

        return $this->dao->get_customer_rental_details($customer_id);
    }

    // custom function for the update modal for frontend part
    public function get_film_by_id($id)
    {
        return $this->dao->get_film_by_id($id);
    }
}
