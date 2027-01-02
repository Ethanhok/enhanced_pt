<?php

class DashboardModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    
    public function getBestSellingProducts()
    {
        $sql = "SELECT 
                    p.fld_product_num,
                    p.fld_product_name,
                    p.fld_product_price,
                    SUM(od.fld_order_detail_quantity) AS total_quantity_sold,
                    SUM(od.fld_order_detail_quantity * p.fld_product_price) AS total_revenue
                FROM tbl_orders_details_a215521 od
                JOIN tbl_products_a215521 p ON od.fld_product_num = p.fld_product_num
                GROUP BY p.fld_product_num, p.fld_product_name, p.fld_product_price
                ORDER BY total_quantity_sold DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSalesByStaff()
    {
        $sql = "SELECT 
                    s.fld_staff_num,
                    s.fld_staff_name,
                    COUNT(DISTINCT o.fld_order_num) AS total_orders,
                    SUM(od.fld_order_detail_quantity * p.fld_product_price) AS total_sales
                FROM tbl_orders_a215521 o
                JOIN tbl_orders_details_a215521 od ON o.fld_order_num = od.fld_order_num
                JOIN tbl_products_a215521 p ON od.fld_product_num = p.fld_product_num
                JOIN tbl_staffs_a215521 s ON o.fld_staff_num = s.fld_staff_num
                GROUP BY s.fld_staff_num, s.fld_staff_name
                ORDER BY total_sales DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
