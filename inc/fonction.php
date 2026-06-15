<?php 
  function dbconnect() {
    static $connect = null;
    if($connect == null) {
        $connect = mysqli_connect('localhost','root','','employees');
        if(!$connect) {
            die('Error of connexion to the base'.mysqli_connect_error());
        }
        mysqli_set_charset($connect,'utf8mb4');
    }
    return $connect;
}



function maka_departemts_retra()
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT departments.dept_no as Numero_Dept, departments.dept_name as Nom_Depart, employees.first_name as Nom_Manager FROM departments JOIN dept_manager ON departments.dept_no=dept_manager.dept_no  JOIN employees ON employees.emp_no=dept_manager.emp_no GROUP BY Nom_Depart " ;
    $mtambatra = mysqli_query(dbconnect(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}



function maka_departemts_employes()
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT employees.first_name as nom , dept_emp.dept_no as numero_departement FROM dept_emp JOIN employees ON employees.emp_no=dept_emp.emp_no GROUP BY nom " ;
    $mtambatra = mysqli_query(dbconnect(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}

function employe_par_depart ($departement) {

    $requete = "SELECT employees.first_name as nom ,employees.emp_no as num , dept_emp.dept_no as numero_departement, departments.dept_name as nom_departement FROM employees
     JOIN dept_emp ON dept_emp.emp_no=employees.emp_no JOIN departments
    ON departments.dept_no=dept_emp.dept_no  WHERE dept_emp.dept_no = '$departement'  " ;

    $mtambatra = mysqli_query(dbconnect(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}


function propos_employe ($num_employe) {


    $requete = "SELECT * FROM employees WHERE emp_no= $num_employe " ;

    $mtambatra = mysqli_query(dbconnect(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}


?>