<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Challenge;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::connection('sandbox')->disableForeignKeyConstraints();
        DB::connection('sandbox')->table('departamentos')->truncate();
        DB::connection('sandbox')->table('empleados')->truncate();
        DB::connection('sandbox')->table('clientes')->truncate();
        DB::connection('sandbox')->table('ordenes')->truncate();
        Schema::connection('sandbox')->enableForeignKeyConstraints();

        DB::connection('sandbox')->table('departamentos')->insert([
            ['id' => 1, 'nombre' => 'Recursos Humanos', 'ubicacion' => 'Planta 1, Edificio A', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre' => 'Tecnología', 'ubicacion' => 'Planta 2, Edificio B', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nombre' => 'Ventas', 'ubicacion' => 'Planta 1, Edificio B', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nombre' => 'Marketing', 'ubicacion' => 'Planta 3, Edificio A', 'created_at' => now(), 'updated_at' => now()], // Sin empleados
        ]);

        DB::connection('sandbox')->table('empleados')->insert([
            ['id' => 1, 'departamento_id' => 2, 'nombre' => 'Ana López', 'puesto' => 'Desarrollador Backend', 'salario' => 60000.00, 'fecha_contratacion' => '2023-01-15', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'departamento_id' => 2, 'nombre' => 'Carlos Pérez', 'puesto' => 'Desarrollador Frontend', 'salario' => 55000.00, 'fecha_contratacion' => '2023-03-10', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'departamento_id' => 1, 'nombre' => 'María García', 'puesto' => 'Gerente de RH', 'salario' => 70000.00, 'fecha_contratacion' => '2022-05-20', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'departamento_id' => 3, 'nombre' => 'Luisa Martínez', 'puesto' => 'Vendedora', 'salario' => 45000.00, 'fecha_contratacion' => '2024-01-05', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'departamento_id' => 2, 'nombre' => 'Pedro Sánchez', 'puesto' => 'DevOps Engineer', 'salario' => 65000.00, 'fecha_contratacion' => '2021-11-01', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        DB::connection('sandbox')->table('clientes')->insert([
            ['id' => 1, 'nombre' => 'Acme Corp', 'empresa' => 'Acme', 'correo' => 'contacto@acme.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'nombre' => 'Stark Industries', 'empresa' => 'Stark Ind.', 'correo' => 'ventas@stark.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'nombre' => 'Wayne Enterprises', 'empresa' => 'Wayne Ent.', 'correo' => 'info@wayne.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'nombre' => 'Oscorp', 'empresa' => 'Oscorp', 'correo' => 'billing@oscorp.com', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'nombre' => 'Daily Bugle', 'empresa' => 'News Corp', 'correo' => 'prensa@bugle.com', 'created_at' => now(), 'updated_at' => now()], // Sin ordenes
        ]);

        DB::connection('sandbox')->table('ordenes')->insert([
            ['id' => 1, 'cliente_id' => 1, 'fecha' => '2023-10-05', 'total' => 1200.50, 'estado' => 'completada', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'cliente_id' => 1, 'fecha' => '2023-11-12', 'total' => 850.00, 'estado' => 'completada', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'cliente_id' => 2, 'fecha' => now()->format('Y-m-d'), 'total' => 4500.00, 'estado' => 'pendiente', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'cliente_id' => 3, 'fecha' => now()->subDays(5)->format('Y-m-d'), 'total' => 320.75, 'estado' => 'completada', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'cliente_id' => 4, 'fecha' => '2022-05-20', 'total' => 999.99, 'estado' => 'cancelada', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'cliente_id' => 2, 'fecha' => now()->subDays(20)->format('Y-m-d'), 'total' => 150.00, 'estado' => 'cancelada', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::disableForeignKeyConstraints();
        Module::truncate();
        Challenge::truncate();
        Schema::enableForeignKeyConstraints();

        $moduloBasic = Module::create([
            'title' => 'Fundamentos de SQL',
            'description' => 'Aprende las sentencias básicas para consultar datos en una base de datos relacional.',
            'order' => 1,
        ]);

        $moduloBasic->challenges()->createMany([
            [
                'title' => 'Tu primera consulta: SELECT *',
                'instructions' => '<p>La sentencia más básica en SQL es <code>SELECT</code>, la cual se utiliza para recuperar datos de una base de datos.</p><p>Escribe una consulta debajo para seleccionar todos los registros (usando <code>*</code>) de la tabla <strong>empleados</strong>.</p>',
                'documentation' => 'El comando <code>SELECT * FROM tabla;</code> trae absolutamente todas las columnas y filas que existan en esa tabla.',
                'expected_query' => 'SELECT * FROM empleados;',
                'difficulty' => 'easy',
                'order' => 1,
            ],
            [
                'title' => 'Seleccionando columnas específicas',
                'instructions' => '<p>A menudo no necesitamos todas las columnas de una tabla. Podemos especificar cuáles queremos separadas por comas.</p><p>Recupera únicamente el <strong>nombre</strong> y el <strong>puesto</strong> de todos los empleados.</p>',
                'documentation' => '<code>SELECT columna1, columna2 FROM tabla;</code> te devolverá solo esas columnas, reduciendo la cantidad de datos transmitidos.',
                'expected_query' => 'SELECT nombre, puesto FROM empleados;',
                'difficulty' => 'easy',
                'order' => 2,
            ],
            [
                'title' => 'Filtrando con WHERE',
                'instructions' => '<p>La cláusula <code>WHERE</code> se utiliza para extraer solo aquellos registros que cumplen con una condición específica.</p><p>Escribe una consulta para obtener todos los datos de los empleados cuyo <strong>departamento_id</strong> sea igual a <strong>2</strong> (Tecnología).</p>',
                'documentation' => 'Ejemplo: <code>SELECT * FROM tabla WHERE condicion;</code>. Para igualdad se usa <code>=</code>.',
                'expected_query' => 'SELECT * FROM empleados WHERE departamento_id = 2;',
                'difficulty' => 'medium',
                'order' => 3,
            ]
        ]);
        
        $moduloIntermedio = Module::create([
            'title' => 'Consultas Avanzadas y Joins',
            'description' => 'Aprende a cruzar información entre diferentes tablas utilizando las distintas técnicas de JOIN.',
            'order' => 2,
        ]);

        $moduloIntermedio->challenges()->createMany([
            [
                'title' => 'Inner Join: Cruzando Tablas',
                'instructions' => '<p>Para obtener datos de dos tablas conectadas por una llave foránea utilizamos <code>INNER JOIN</code>.</p><p>Realiza una consulta que seleccione el <strong>empleados.nombre</strong>, <strong>empleados.puesto</strong> y el <strong>departamentos.nombre</strong> (como nombre_depto) de todos los empleados cruzando ambas tablas.</p>',
                'documentation' => '<code>SELECT t1.col, t2.col FROM tabla1 t1 INNER JOIN tabla2 t2 ON t1.llave_foranea = t2.id;</code>',
                'expected_query' => 'SELECT empleados.nombre, empleados.puesto, departamentos.nombre as nombre_depto FROM empleados INNER JOIN departamentos ON empleados.departamento_id = departamentos.id;',
                'difficulty' => 'medium',
                'order' => 1,
            ],
            [
                'title' => 'Left Join: Cuentas sin clientes',
                'instructions' => '<p>El <code>LEFT JOIN</code> devuelve todos los registros de la tabla izquierda, y los registros coincidentes de la tabla derecha (completando con <code>NULL</code> si no hay coincidencia).</p><p>Devuelve el <strong>nombre del cliente</strong>, su <strong>correo</strong> y el <strong>total</strong> de las órdenes provenientes de <code>clientes</code> (izquierda) y <code>ordenes</code> (derecha). Así podremos ver aquéllos clientes que nunca han comprado nada.</p>',
                'documentation' => 'Asegúrate de poner la tabla clientes primero, y usar LEFT JOIN ordenes. <code>SELECT clientes.nombre, clientes.correo, ordenes.total FROM clientes LEFT JOIN ordenes ON clientes.id = ordenes.cliente_id;</code>',
                'expected_query' => 'SELECT clientes.nombre, clientes.correo, ordenes.total FROM clientes LEFT JOIN ordenes ON clientes.id = ordenes.cliente_id;',
                'difficulty' => 'medium',
                'order' => 2,
            ],
            [
                'title' => 'Right Join: Cruzando a la inversa',
                'instructions' => '<p>A la inversa que su hermano, el <code>RIGHT JOIN</code> devuelve todos los registros de la tabla derecha, y los registros de la tabla izquierda que hagan match.</p><p>Extrae todos los <strong>departamentos.nombre</strong> sin importar si tienen empleados asignados, acompáñados del <strong>empleados.nombre</strong> cruzando <code>empleados</code> (izquierda) hacia <code>departamentos</code> (derecha).</p>',
                'documentation' => 'Esto retornará `NULL` en el nombre del empleado para aquellos departamentos recién creados. <code>SELECT departamentos.nombre, empleados.nombre FROM empleados RIGHT JOIN departamentos ON empleados.departamento_id = departamentos.id;</code>',
                'expected_query' => 'SELECT departamentos.nombre, empleados.nombre FROM empleados RIGHT JOIN departamentos ON empleados.departamento_id = departamentos.id;',
                'difficulty' => 'medium',
                'order' => 3,
            ],
            [
                'title' => 'Full Outer Join: Todos contra Todos (Simulado)',
                'instructions' => '<p>MySQL no soporta nativamente <code>FULL OUTER JOIN</code>. Para lograr recuperar todos los registros de ambas tablas, cruzados o sueltos, debemos unir un Left Join con un Right Join empleando <code>UNION</code>.</p><p>Escribe una consulta que devuelva exactamente los mismos campos (<strong>clientes.nombre, ordenes.total</strong>) simulando un Full Outer Join entre clientes y ordenes. Debes recuperar clientes sin ordenes y órdenes (si las hubiera) sin clientes.</p>',
                'documentation' => 'Une dos consultas idénticas (una izquierda, una derecha). <code>SELECT col1, col2 FROM t1 LEFT JOIN t2 ON ... UNION SELECT col1, col2 FROM t1 RIGHT JOIN t2 ON ...;</code>',
                'expected_query' => 'SELECT clientes.nombre, ordenes.total FROM clientes LEFT JOIN ordenes ON clientes.id = ordenes.cliente_id UNION SELECT clientes.nombre, ordenes.total FROM clientes RIGHT JOIN ordenes ON clientes.id = ordenes.cliente_id;',
                'difficulty' => 'hard',
                'order' => 4,
            ]
        ]);
        
        $moduloAgregacion = Module::create([
            'title' => 'Funciones de Agregación',
            'description' => 'Aprende a calcular totales, promedios y contar registros usando funciones matemáticas de SQL.',
            'order' => 3,
        ]);

        $moduloAgregacion->challenges()->createMany([
            [
                'title' => 'Contando Empleados',
                'instructions' => '<p>La función <code>COUNT()</code> devuelve el número de filas que coinciden con un criterio especificado.</p><p>Obtén el de total de empleados registrados en la compañía usando esta función.</p>',
                'documentation' => '<code>SELECT COUNT(columna_o_asterisco) FROM tabla;</code>',
                'expected_query' => 'SELECT COUNT(*) FROM empleados;',
                'difficulty' => 'easy',
                'order' => 1,
            ],
            [
                'title' => 'Nómina Sumarizada',
                'instructions' => '<p>La función <code>SUM()</code> devuelve la suma total de una columna numérica.</p><p>Calcula la suma total de los <strong>salarios</strong> de todos los empleados.</p>',
                'documentation' => '<code>SELECT SUM(columna_numerica) FROM tabla;</code>',
                'expected_query' => 'SELECT SUM(salario) FROM empleados;',
                'difficulty' => 'easy',
                'order' => 2,
            ],
            [
                'title' => 'Agrupación Básica (GROUP BY)',
                'instructions' => '<p>La sentencia <code>GROUP BY</code> agrupa filas que tienen los mismos valores en filas de resumen.</p><p>Muestra el <strong>departamento_id</strong> y el número total de empleados (usando <code>COUNT(*)</code>) que pertenecen a cada departamento.</p>',
                'documentation' => '<code>SELECT columna, COUNT(*) FROM tabla GROUP BY columna;</code>',
                'expected_query' => 'SELECT departamento_id, COUNT(*) FROM empleados GROUP BY departamento_id;',
                'difficulty' => 'medium',
                'order' => 3,
            ],
            [
                'title' => 'Agrupación con Joins',
                'instructions' => '<p>Podemos combinar JOINS con agrupación para obtener resultados más legibles.</p><p>Lista el <strong>nombre</strong> de cada departamento junto con el salario promedio (<code>AVG()</code>) de sus empleados correspondientes.</p>',
                'documentation' => 'Requiere hacer JOIN entre departamentos y empleados, seleccionar el nombre del departamento y la función AVG() del salario, y agrupar por el nombre.',
                'expected_query' => 'SELECT departamentos.nombre, AVG(empleados.salario) FROM departamentos INNER JOIN empleados ON departamentos.id = empleados.departamento_id GROUP BY departamentos.nombre;',
                'difficulty' => 'hard',
                'order' => 4,
            ]
        ]);

        $moduloSubconsultas = Module::create([
            'title' => 'Subconsultas en SQL',
            'description' => 'Explora cómo utilizar el resultado de una consulta dentro de otra consulta mayor.',
            'order' => 4,
        ]);

        $moduloSubconsultas->challenges()->createMany([
            [
                'title' => 'Subconsulta simple escalar',
                'instructions' => '<p>Podemos usar una Subconsulta en un <code>WHERE</code> para comparar dinámicamente.</p><p>Obtén el <strong>nombre</strong> y <strong>puesto</strong> de los empleados que ganan por encima del salario promedio (<code>AVG()</code>) de toda la compañía.</p>',
                'documentation' => '<code>SELECT col FROM tabla WHERE col > (SELECT AVG(col) FROM tabla);</code>',
                'expected_query' => 'SELECT nombre, puesto FROM empleados WHERE salario > (SELECT AVG(salario) FROM empleados);',
                'difficulty' => 'medium',
                'order' => 1,
            ],
            [
                'title' => 'Subconsulta con IN',
                'instructions' => '<p>Para comprobar si un valor existe en una lista de resultados derivada de otra consulta utilizamos <code>IN</code>.</p><p>Contamos con las tablas <code>clientes</code> y <code>ordenes</code>. Selecciona todos los <strong>nombres</strong> de los clientes que han realizado al menos una orden completada (<code>estado = "completada"</code>).</p>',
                'documentation' => 'Aplica la subconsulta filtrando la llave primaria obtenida mediante un filtro de estado secundario: <code>SELECT nombre FROM clientes WHERE id IN (...);</code>',
                'expected_query' => 'SELECT nombre FROM clientes WHERE id IN (SELECT cliente_id FROM ordenes WHERE estado = \'completada\');',
                'difficulty' => 'hard',
                'order' => 2,
            ]
        ]);

        $moduloFunciones = Module::create([
            'title' => 'Funciones de Texto y Fechas',
            'description' => 'Descubre cómo manipular cadenas de caracteres y calcular tiempos.',
            'order' => 5,
        ]);

        $moduloFunciones->challenges()->createMany([
            [
                'title' => 'Formateo de Texto a Mayúsculas',
                'instructions' => '<p>La función <code>UPPER()</code> convierte un texto a mayúsculas.</p><p>Devuelve una lista con el <strong>nombre</strong> de todos los clientes convertido íntegramente a mayúsculas.</p>',
                'documentation' => '<code>SELECT UPPER(columna) FROM tabla;</code>',
                'expected_query' => 'SELECT UPPER(nombre) FROM clientes;',
                'difficulty' => 'easy',
                'order' => 1,
            ],
            [
                'title' => 'Filtros Dinámicos por Fecha',
                'instructions' => '<p>SQL cuenta con funciones nativas para separar o alterar partes de un registro <code>DATE</code> o <code>TIMESTAMP</code>.</p><p>Encuentra los empleados que fueron contratados específicamente en el año <strong>2023</strong> empleando la función <code>YEAR()</code> sobre la fecha_contratacion.</p>',
                'documentation' => '<code>SELECT * FROM tabla WHERE YEAR(columna_fecha) = 2023;</code>',
                'expected_query' => 'SELECT * FROM empleados WHERE YEAR(fecha_contratacion) = 2023;',
                'difficulty' => 'medium',
                'order' => 2,
            ]
        ]);
    }
}
