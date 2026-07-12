<?php
require 'includes/funciones.php';
incluirTemplate('header'); ?>

    <main class="contenedor seccion contenido-centrado">
      <h1>Casa en Venta Frente el Bosque</h1>
      <picture>
        <source srcset="build/img/destacada.webp" type="img/webp" />
        <source srcset="build/img/destacada.jpg" type="img/jpeg" />
        <img src="build/img/destacada.jpg" alt="destacada" loading="lazy" />
      </picture>
      <div class="resumen-propiedad">
        <p class="precio">300.000$</p>
        <ul class="iconos-caracteristicas">
          <li>
            <img
              class="icono"
              src="build/img/icono_wc.svg"
              alt="icono wc"
              loading="lazy"
            />
            <p>3</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_estacionamiento.svg"
              alt="icono estacionamiento"
              loading="lazy"
            />
            <p>3</p>
          </li>
          <li>
            <img
              class="icono"
              src="build/img/icono_dormitorio.svg"
              alt="icono dormitorio"
              loading="lazy"
            />
            <p>4</p>
          </li>
        </ul>
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam
          deleniti dicta quam culpa nesciunt magni earum, dolor alias molestias
          voluptatum impedit aut facere sunt ad et aliquam maiores vitae
          recusandae! Lorem, ipsum dolor sit amet consectetur adipisicing elit.
          Ea, ab aliquam alias eligendi culpa earum ipsum atque nostrum minus
          deserunt placeat vel distinctio maiores suscipit id nobis quia minima
          rem!Lorem Lorem ipsum dolor sit amet consectetur adipisicing elit.
          Architecto molestias quam adipisci, sit laborum itaque reprehenderit
          enim impedit ex aliquid vero laudantium, ducimus incidunt modi,
          eveniet vel error eum eligendi.
        </p>
      </div>
    </main>
<?php
incluirTemplate('footer') ?>