SELECT * FROM departments;

SELECT departments.dept_no as Numero_Dept, departments.dept_name as Nom_Depart FROM departments ;

SELECT departments.dept_no as Numero_Dept, departments.dept_name as Nom_Depart, employees.first_name as Nom_Manager FROM departments JOIN dept_manager ON departments.dept_no=dept_manager.dept_no  JOIN employees ON employees.emp_no=dept_manager.emp_no ;


SELECT departments.dept_no as Numero_Dept, departments.dept_name as Nom_Depart, employees.first_name as Nom_Manager FROM departments JOIN dept_manager ON departments.dept_no=dept_manager.dept_no JOIN employees ON employees.emp_no=dept_manager.emp_no ;

CREATE OR REPLACE VIEW  v_depart_et_manager AS (SELECT departments.dept_no as Numero_Dept, departments.dept_name as Nom_Depart, employees.first_name as Nom_Manager FROM departments JOIN dept_manager ON departments.dept_no=dept_manager.dept_no JOIN employees ON employees.emp_no=dept_manager.emp_no ) ;

SELECT * FROM employees JOIN dept_emp ON employees.emp_no=dept_emp.emp_no;

SELECT employees.first_name as Nom_employe, dept_emp.dept_no as Numero_Departement, departments.dept_name as Nom_Departement FROM dept_emp JOIN employees ON employees.emp_no=dept_emp.emp_no JOIN departments ON departments.dept_no=dept_emp.emp_no;

SELECT employees.first_name as nom , dept_emp.dept_no as numero_departement FROM dept_emp JOIN employees ON employees.emp_no=dept_emp.emp_no GROUP BY nom WHERE numero_departement LIKE '$departement'



SELECT employees.first_name as nom ,employees.emp_no as num , dept_emp.dept_no as numero_departement FROM dept_emp JOIN employees 
    ON employees.emp_no=dept_emp.emp_no JOIN departments
     ON departments.dept_no=dept_emp.dept_no WHERE departments.dept_no = '$departement'

SELECT employees.first_name as nom ,employees.emp_no as num , dept_emp.dept_no as numero_departement FROM employees JOIN dept_emp ON dept_emp.emp_no=employees.emp_no WHERE dept_emp.dept_no = 'd004' ;



SELECT e.emp_no AS Numero_Employe, e.first_name AS nom, e.last_name AS Prenom, e.birth_date, e.hire_date, departments.dept_name as Nom_Departement  FROM employees e JOIN dept_emp ON e.emp_no=dept_emp.emp_no JOIN departments ON departments.dept_no.dept_emp.dept_no WHERE 1=1 ;


 AND TIMESTAMPDIFF (YEAR , e.birth_date  , CURDATE() ) >= %d 

 SELECT * FROM titles WHERE emp_no= $id ORDER BY  from_date 
 SELECT * FROM salaries WHERE emp_no='$id' ORDER BY from_date 