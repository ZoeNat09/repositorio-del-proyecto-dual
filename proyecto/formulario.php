<?php
require 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitud</title>
    <link rel="icon" type="image/png" href="favicon.png">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #ADD8E6 100%);
            min-height: 100vh;
        }

        /* Menú lateral fijo */
        .menu {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background-color: #1e3a8a;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            overflow-y: auto;
        }
        .menu ul { list-style: none; }
        .menu > ul > li { position: relative; border-bottom: 1px solid #1e40af; }
        .menu ul a {
            display: block; color: #ffffff; text-decoration: none;
            font-weight: 700; font-size: 14px; padding: 15px 20px;
            text-transform: uppercase; letter-spacing: 1.5px;
            transition: background-color 0.3s ease, padding-left 0.3s ease;
        }
        .menu > ul > li > a:hover { background-color: #2563eb; padding-left: 25px; }
        .menu ul ul { display: none; background-color: #172554; }
        .menu ul li:hover > ul { display: block; }
        .menu ul ul a {
            font-size: 13px; font-weight: 600; padding: 12px 20px 12px 35px;
            text-transform: none; letter-spacing: 0.5px; color: #dbeafe;
            border-bottom: 1px solid #1e3a8a;
        }
        .menu ul ul a:hover { background-color: #3b82f6; color: #ffffff; padding-left: 40px; }
        .menu > ul > li:has(ul) > a::after { content: "▾"; float: right; font-size: 14px; }

        /* Contenedor principal de la página (respeta el ancho del menú) */
        .contenido-pagina {
            margin-left: 280px;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* Formulario ampliado */
        form {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 1050px; /* <--- Aumentado para que sea más ancho y espacioso */
        }

        h2 {
            text-align: center;
            color: #1b67da;
            margin-bottom: 25px;
            font-size: 28px;
        }

        h3 {
            margin-top: 25px;
            margin-bottom: 15px;
            color: #444;
            border-bottom: 2px solid #2f56ac;
            padding-bottom: 5px;
        }

        h4 {
            color: #356cc0;
            margin-top: 20px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        .campo-bloque {
            display: flex;
            flex-direction: column;
            margin-bottom: 15px;
        }

        label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="number"],
        input[type="tel"],
        select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
            font-size: 14px;
            width: 100%;
            box-sizing: border-box;
        }

        input:focus,
        select:focus {
            border-color: #3a6ddd;
            box-shadow: 0px 0px 5px rgba(34, 101, 177, 0.5);
        }

        .radio-group {
            display: inline-flex;
            align-items: center;
            margin-right: 20px;
            margin-top: 5px;
        }

        .radio-group input {
            margin-right: 6px;
        }

        button {
            margin-top: 15px;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #4870bb;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }

        button:hover {
            background: #3a58b9;
        }

        .btn-eliminar {
            background: #c94c4c;
            margin-top: 5px;
        }

        .btn-eliminar:hover {
            background: #a83232;
        }

        .nav {
            text-align: center;
            margin-top: 15px;
        }

        .logo {
            width: 200px;
            height: auto;
            display: block;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            background-color: #356cc0;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .material-bloque {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #fafafa;
        }
    </style>
</head>

<body>

    <?php include 'menu_vertical.php'; ?>

    <main class="contenido-pagina">
        <form action="guardar.php" method="POST">

            <img src="logo.png" alt="Logo" class="logo">

            <h2>Oficio de Solicitud</h2>

            <div class="campo-bloque">
                <h3>Datos del solicitante</h3>
                <label>*Nombre del solicitante:</label>
                <input type="text" name="nombre_solicitante" required>
            </div>

            <div class="campo-bloque">
                <label>*Cargo:</label>
                <select name="puesto" required>
                    <option value="">-- Seleccione el cargo --</option>
                    <option>Primer Delegado/a</option>
                    <option>Primer Delegado/a Suplente</option>
                    <option>Segundo Delegado/a</option>
                    <option>Segundo Delegado/a Suplente</option>
                    <option>Tercer Delegado/a</option>
                    <option>Tercer delegado/a suplente</option>
                    <option>Presidente copaci</option>
                    <option>Suplente Presidente Copaci</option>
                    <option>Secretario Copaci</option>
                    <option>Suplente Secretario Copaci</option>
                    <option>Tesorero Copaci</option>
                    <option>Primer Vocal</option>
                    <option>Segundo Vocal</option>
                    <option>Otro</option>
                </select>
            </div>

            <div class="campo-bloque">
                <label>*Telefono:</label>
                <input type="tel" name="telefono" required>
            </div>

            <div class="campo-bloque">
                <label>*Calle beneficiada:</label>
                <input type="text" name="calle_beneficiada" required>
            </div>

            <div class="campo-bloque">
                <label>*Region:</label>
                <select id="region" name="nombre_region" required>
                    <option value="">-- Seleccione una región --</option>
                    <option value="1">HUITZIZILAPAN</option>
                    <option value="2">TLALMIMILOLPAN</option>
                    <option value="3">ATARASQUILLO</option>
                    <option value="4">AMEYALCO</option>
                    <option value="5">LERMA</option>
                    <option value="6">TULTEPEC</option>
                    <option value="7">PERALTA-XOCHICUAUTLA-ANALCO</option>
                    <option value="8">PARTIDAS - PARQUE INDUSTRIAL</option>
                </select>
            </div>

            <div class="campo-bloque">
                <label>*Comunidad:</label>
                <select id="comunidad" name="comunidad" required>
                    <option value="">-- Seleccione una comunidad --</option>
                </select>
            </div>

            <h3>Material Solicitado</h3>

            <div id="contenedorMateriales">
                <!-- MATERIAL 1 -->
                <div class="material-bloque" data-indice="0">
                    <h4>Material 1</h4>

                    <div class="campo-bloque">
                        <label>*Cantidad:</label>
                        <input type="number" class="cantidad" name="materiales[0][cantidad]" min="1" required>
                    </div>

                    <div class="campo-bloque">
                        <label>*Descripción:</label>
                        <input type="text" class="descripcion" name="materiales[0][descripcion]" required>
                    </div>

                    <div class="campo-bloque">
                        <label>*Categoría:</label>
                        <div>
                            <div class="radio-group">
                                <input type="radio" name="materiales[0][categoria]" value="drenaje" required>
                                <label style="font-weight:normal;">Drenaje</label>
                            </div>
                            <div class="radio-group">
                                <input type="radio" name="materiales[0][categoria]" value="agua potable">
                                <label style="font-weight:normal;">Agua potable</label>
                            </div>
                        </div>
                    </div>

                    <div class="campo-bloque">
                        <label>*Mts:</label>
                        <input type="number" class="metros" name="materiales[0][metros]" step="0.01" readonly required>
                    </div>
                </div>
            </div>

            <!-- BOTÓN AGREGAR MATERIAL -->
            <button type="button" onclick="agregarMaterial()">
                + Agregar material
            </button>

            <!-- BOTÓN GUARDAR -->
            <button type="submit">
                Guardar solicitud
            </button>

        </form>
    </main>

    <script>
    /* =====================================================
       CARGAR COMUNIDADES SEGÚN LA REGIÓN
       ===================================================== */
    document.addEventListener("DOMContentLoaded", function() {
        const selectRegion = document.getElementById("region");
        const selectComunidad = document.getElementById("comunidad");

        selectRegion.addEventListener("change", function() {
            const idRegion = this.value;

            if (idRegion === "") {
                selectComunidad.innerHTML = '<option value="">-- Seleccione una comunidad --</option>';
                return;
            }

            selectComunidad.innerHTML = '<option value="">Cargando...</option>';

            fetch("obtener_comunidades.php?id_region=" + encodeURIComponent(idRegion))
            .then(function(response) {
                if (!response.ok) {
                    throw new Error("Error HTTP: " + response.status);
                }
                return response.json();
            })
            .then(function(data) {
                selectComunidad.innerHTML = '<option value="">-- Seleccione una comunidad --</option>';

                if (data.length === 0) {
                    selectComunidad.innerHTML = '<option value="">No hay comunidades</option>';
                    return;
                }

                data.forEach(function(com) {
                    const option = document.createElement("option");
                    option.value = com.nombre_comunidad;
                    option.textContent = com.nombre_comunidad;
                    selectComunidad.appendChild(option);
                });
            })
            .catch(function(error) {
                console.error("Error:", error);
                selectComunidad.innerHTML = '<option value="">Error al cargar</option>';
            });
        });
    });

    let siguienteIndice = 1;

    function calcularMetrosMaterial(material) {
        const cantidad = material.querySelector(".cantidad");
        const metros = material.querySelector(".metros");
        const categoria = material.querySelector('input[type="radio"]:checked');
        const cantidadValor = parseFloat(cantidad.value) || 0;

        if (categoria && cantidadValor > 0) {
            if (categoria.value === "drenaje") {
                metros.value = (cantidadValor * 0.9).toFixed(2);
            } else if (categoria.value === "agua potable") {
                metros.value = (cantidadValor * 6).toFixed(2);
            }
        } else {
            metros.value = "";
        }
    }

    function activarCalculo(material) {
        const cantidad = material.querySelector(".cantidad");
        const categorias = material.querySelectorAll('input[type="radio"]');

        cantidad.addEventListener("input", function() {
            calcularMetrosMaterial(material);
        });

        categorias.forEach(function(categoria) {
            categoria.addEventListener("change", function() {
                calcularMetrosMaterial(material);
            });
        });
    }

    const primerMaterial = document.querySelector(".material-bloque");
    activarCalculo(primerMaterial);

    function agregarMaterial() {
        const contenedor = document.getElementById("contenedorMateriales");
        const indice = siguienteIndice;
        siguienteIndice++;

        const numeroVisible = document.querySelectorAll(".material-bloque").length + 1;
        const nuevoMaterial = document.createElement("div");
        nuevoMaterial.className = "material-bloque";
        nuevoMaterial.dataset.indice = indice;

        nuevoMaterial.innerHTML = `
            <h4>Material ${numeroVisible}</h4>
            <div class="campo-bloque">
                <label>*Cantidad:</label>
                <input type="number" class="cantidad" name="materiales[${indice}][cantidad]" min="1" required>
            </div>
            <div class="campo-bloque">
                <label>*Descripción:</label>
                <input type="text" class="descripcion" name="materiales[${indice}][descripcion]" required>
            </div>
            <div class="campo-bloque">
                <label>*Categoría:</label>
                <div>
                    <div class="radio-group">
                        <input type="radio" name="materiales[${indice}][categoria]" value="drenaje" required>
                        <label style="font-weight:normal;">Drenaje</label>
                    </div>
                    <div class="radio-group">
                        <input type="radio" name="materiales[${indice}][categoria]" value="agua potable">
                        <label style="font-weight:normal;">Agua potable</label>
                    </div>
                </div>
            </div>
            <div class="campo-bloque">
                <label>*Mts:</label>
                <input type="number" class="metros" name="materiales[${indice}][metros]" step="0.01" readonly required>
            </div>
            <button type="button" class="btn-eliminar" onclick="eliminarMaterial(this)">
                Eliminar material
            </button>
        `;

        contenedor.appendChild(nuevoMaterial);
        activarCalculo(nuevoMaterial);
    }

    function eliminarMaterial(boton) {
        const material = boton.closest(".material-bloque");
        if (material) {
            material.remove();
        }
    }
    </script>

</body>
</html>