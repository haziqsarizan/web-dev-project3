<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash"    => $flash
        ]);
    }

    public function save() {
        $data = $_POST;
        $this->detailModel->create($data);
        $this->flash('Product added to order successfully.', 'success');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($data['order_num']));
        exit;
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }

        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->detailModel->update($data);
        $this->flash('Order detail updated successfully.', 'success');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($data['order_num']));
        exit;
    }

    public function delete($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $orderNum = $detail['fld_order_num'];
        $this->detailModel->delete($id);
        $this->flash('Product removed from order successfully.', 'danger');

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($orderNum));
        exit;
    }
}

?>