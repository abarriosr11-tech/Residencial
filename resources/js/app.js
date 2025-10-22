/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';
import { createApp } from 'vue';

// Import components
import Multiselect from '@suadelabs/vue3-multiselect';


/**
 * Next, we will create a fresh Vue application instance. You may then begin
 * registering components with the application instance so they are ready
 * to use in your application's views. An example is included for you.
 */

const app = createApp({});

import PagoComponent from './components/pago/PagoComponent.vue';
app.component('pago-component', PagoComponent);

import VerVisitanteComponent from './components/verVisitante/VerVisitanteComponent.vue';
app.component('ver-visitante-component', VerVisitanteComponent);

import VisitanteComponent from './components/visitante/VisitanteComponent.vue';
app.component('visitante-component', VisitanteComponent);

import ResidenteComponent from './components/Residente/ResidenteComponent.vue';
app.component('residente-component', ResidenteComponent);

import IncidenciaComponent from './components/incidencia/IncidenciaComponent.vue';
app.component('incidencia-component', IncidenciaComponent);

import UsuarioComponent from './components/usuario/UsuarioComponent.vue';
app.component('usuario-component', UsuarioComponent);




import ExampleComponent from './components/ExampleComponent.vue';
app.component('example-component', ExampleComponent);

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// Object.entries(import.meta.glob('./**/*.vue', { eager: true })).forEach(([path, definition]) => {
//     app.component(path.split('/').pop().replace(/\.\w+$/, ''), definition.default);
// });

/**
 * Finally, we will attach the application instance to a HTML element with
 * an "id" attribute of "app". This element is included with the "auth"
 * scaffolding. Otherwise, you will need to add an element yourself.
 */
app.component('multiselect', Multiselect)
app.mount('#app');
