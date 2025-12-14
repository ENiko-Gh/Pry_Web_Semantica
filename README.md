

![alt text](assets/espe-seeklogo.png)

## Nombre:
#### Edison Nicolas Guamialama Haro

#### NRC -  29692



<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>



# API REST con Web Semántica (JSON-LD) en Laravel

## Descripción
API REST desarrollada en Laravel que incorpora Web Semántica mediante JSON-LD en todos sus modelos.

## Modelos implementados
- Doctores
- Pacientes
- Citas
- Especialidades

## Endpoints
- `GET /api/doctors` - Lista de doctores en JSON-LD
- `GET /api/doctors/{id}` - Detalle de un doctor
  ![alt text](assets/Doctor-1.png)
- `GET /api/patients` - Lista de pacientes
- `GET /api/patients/{id}` - Detalle de un paciente
- `GET /api/appointments` - Lista de citas
- `GET /api/appointments/{id}` - Detalle de una cita
- `GET /api/specialties` - Lista de especialidades
- `GET /api/specialties/{id}` - Detalle de una especialidad
![alt text](assets/api-doctor.png)
## Aplicación web (Extra)
Aplicación Vue.js que consume la API y muestra los datos semánticos.
- Disponible en: `http://localhost:8000/app.html`
![alt text](assets/Index-html.png)
## Instalación
1. Clonar repositorio
2. `composer install`
3. Configurar `.env` y base de datos
4. `php artisan migrate --seed`
5. `php artisan serve`
6. Acceder a `http://localhost:8000/api/doctors` o `http://localhost:8000/app.html`

![alt text](assets/app-html.png)

## Tecnologías
- Laravel 12
- JSON-LD / Schema.org
- Vue.js 3
- Tailwind CSS

## Autor
### Edison Nicolas Guamialama Haro 

## Licencia
MIT


























## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
