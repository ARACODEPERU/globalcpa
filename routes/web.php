<?php

use App\Http\Controllers\BrandingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobOffersController;
use App\Http\Controllers\KardexController;
use App\Http\Controllers\LocalSaleController;
use App\Http\Controllers\ParametersController;
use App\Http\Controllers\PersonController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\UserController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\ModuloController;
use App\Http\Controllers\WebPageController;
use App\Mail\StudentRegistrationMailable;
use App\Models\District;
use App\Models\Person;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Modules\Blog\Http\Controllers\BlogController;
use Modules\CMS\Http\Controllers\CmsLegalDocumentPublicController;
use Modules\Sales\Http\Controllers\SalesController;
use App\Http\Controllers\WebController;

use Illuminate\Support\Facades\Log;

// PAGINA WEB //
// Route::get('/', [WebPageController::class, 'construction'])->name('construction');
Route::get('/', [WebPageController::class, 'index'])->name('index_main');
Route::get('/home', [WebPageController::class, 'index'])->name('index_main_home');
Route::get('/inicio', function () { return redirect()->route('index_main'); })->name('web_inicio');
//Route::get('/home2', [WebPageController::class, 'index2'])->name('index_main_home2');
Route::get('/nosotros', [WebPageController::class, 'about'])->name('web_about');
Route::get('/por-que-cpa-academy', [WebPageController::class, 'whyCpa'])->name('web_why_cpa');
Route::get('/testimonios', [WebPageController::class, 'testimonials'])->name('web_testimonials');
Route::get('/fag', [WebPageController::class, 'fag'])->name('web_fag');
Route::get('/faq', [WebPageController::class, 'faq'])->name('web_faq');
Route::get('/docentes', [WebPageController::class, 'teachers'])->name('web_teachers');
// Landing pública de cursos gratis (enlace público que muestra el panel CMS).
Route::get('/landing/{menu_id}', [WebPageController::class, 'landing'])
    ->whereNumber('menu_id')
    ->name('cms_free_course_landing');
Route::get('/landing/{slug}', [WebPageController::class, 'landing'])->name('web_landing');
// Ruta desactivada: /academy ya no debe mostrarse.
// Route::get('/academy', [WebPageController::class, 'academy'])->name('web_academy');

// Registro de la vista del articulo. Va aparte del render para que el navegador
// decida con localStorage si corresponde contarla (una vez por dia por articulo).
Route::post('/blog/{url}/vista', [WebPageController::class, 'blog_article_view'])
    ->name('blog_article_view');
    
Route::get('/el-amauta-de-las-niif', [WebPageController::class, 'bookamauta'])->name('web_book_amauta');
Route::get('/planes-de-suscripcion', [WebPageController::class, 'subscriptions'])->name('web_subscriptions');
Route::get('/capacitacion-in-company', [WebPageController::class, 'inCompany'])->name('web_in_company');

Route::post('/planes-de-suscripcion/tracking', [WebPageController::class, 'trackSubscription'])
    ->middleware('throttle:120,1')
    ->name('web_subscriptions_track');
Route::get('/politicas-de-devolucion', [WebPageController::class, 'politicas_devoluciones'])->name('politicas_devoluciones');

Route::get('/Terminos-y-condiciones', [WebPageController::class, 'terms'])->name('terms_main');  //terminos y condiciones
Route::get('/politicas_privacidad', [WebPageController::class, 'privacypolicies'])->name('politicas_privacidad');
Route::get('/terminos-condiciones', [WebPageController::class, 'terms'])->name('terminos_condiciones');
Route::get('/politica-privacidad', [WebPageController::class, 'privacypolicies'])->name('politica_privacidad');
Route::get('/politicas-de-cookies', [WebPageController::class, 'politicas_cookies'])->name('politicas_cookies');

// Página pública de los documentos legales del CMS: siempre muestra la versión
// vigente de cada tipo (la que enlazan las casillas de aceptación).
Route::get('/documentos-legales/{type}', [CmsLegalDocumentPublicController::class, 'show'])
    ->name('legal_document_show');
//Route::get('/terminos-y-condiciones', [WebPageController::class, 'terms'])->name('terms_main'); //ya está hecho

Route::get('/cursos', [WebPageController::class, 'courses'])->name('web_courses');
Route::get('/buscar-cursos', [WebPageController::class, 'searchCourses'])->name('web_search_courses');
// La ficha antigua /curso-descripcion se retiro: solo queda la landing /curso/{slug}.
Route::get('/curso/{id}', [WebPageController::class, 'course_url_slug'])->name('course_url_slug'); // ruta de cursos landing

// Landing publica de suscripciones: todo el contenido de la plantilla y solo
// los planes activos. Es el destino de los enlaces UTM generados en el panel
// (Academico -> Tipo de suscripcion).
Route::get('/suscripciones', [\Modules\Academic\Http\Controllers\AcaSubscriptionTypeController::class, 'landing'])
    ->name('aca_subscriptions_landing');

Route::get('/carrito', [WebPageController::class, 'shopcart'])->name('web_carrito');
Route::post('/carrito/preference', [WebPageController::class, 'cartPreference'])->name('web_cart_preference');
Route::put('/carrito/payment', [WebPageController::class, 'cartProcessPayment'])->name('web_cart_process_payment');
Route::post('/carrito/finalize', [WebPageController::class, 'cartFinalize'])->name('web_cart_finalize');
Route::post('/carrito/abandoned', [WebPageController::class, 'saveAbandonedCart'])->name('web_cart_abandoned');
Route::get('/metodos-de-pago', [WebPageController::class, 'accounts'])->name('web_accounts');
Route::get('/pagar', [WebPageController::class, 'pay'])->name('web_pay');
Route::get('/pagar/{sale?}', [WebPageController::class, 'pay'])->name('web_pagar');
Route::post('/safe_pay', [WebPageController::class, 'pagar'])->name('paying');
Route::post('/user_safe_pay', [WebPageController::class, 'pagar_auth'])->name('paying_auth');
Route::get('/gracias/{id}', [WebPageController::class, 'thanks'])->name('web_thanks');
Route::get('/gracias-cursos/{id}', [WebPageController::class, 'thanks'])->name('web_gracias_por_cursos');
Route::get('/prices/academic', [LandingController::class, 'academicPrices'])->name('academic_prices');


Route::get('/libro-de-reclamaciones',  [WebPageController::class, 'claims'])->name('web_claims');

// E-MAIL //
Route::get('/email', [WebPageController::class, 'email'])->name('web_email');
Route::get('/e-libro-de-reclamaciones', [WebPageController::class, 'eclaims'])->name('web_e_claims');

//////mensajes de whatsapp///////
Route::get('/ask/product/{id}', [LandingController::class, 'redirectToWhatsApp'])->name('whatsapp_send');

/////cunsulta comprobante electronico ///////////
Route::get('/find/invoice', [SalesController::class, 'findInvoice'])->name('find_electronic_invoice');
Route::post('/find/invoice', [SalesController::class, 'clientSearchDocument'])->name('client_search_electronic_invoice');


// BLOG //

// Route::get('/blog/home', [BlogController::class, 'index'])->name('blog_principal');
Route::get('/article/{url}', [BlogController::class, 'article'])->name('blog_article_by_url');
Route::get('/blog/{url}', [BlogController::class, 'article'])->name('blog_article')->fallback();
// Descarga del PDF adjunto del articulo. Solo con sesion: la vista muestra el
// boton unicamente cuando hay usuario autenticado y el articulo tiene archivo.
Route::get('/article/{url}/pdf', [WebPageController::class, 'blog_article_pdf'])
    ->middleware('auth')
    ->name('blog_article_pdf');
// Route::get('/category/{id}', [BlogController::class, 'category'])->name('blog_category');
// Route::get('/policies', [BlogController::class, 'policies'])->name('blog_policies');
// Route::get('/contact-us', [BlogController::class, 'contactUs'])->name('blog_contact_us');

Route::get('/stories/article/{url}', [BlogController::class, 'storiesArticle'])->name('blog_stories_article_by_url');
Route::get('/stories/policies', [BlogController::class, 'storiesPolicies'])->name('blog_stories_policies');
Route::get('/stories/contact-us', [BlogController::class, 'storiesContactUs'])->name('blog_stories_contact_us');
Route::put('/process_payment/{id}/{student_id}', [WebController::class, 'processPayment'])->name('web_process_payment');

// Password Recovery Routes (public)
Route::post('/send-password-recovery', [WebPageController::class, 'sendPasswordRecovery'])->name('web_send_password_recovery');
Route::get('/get-csrf-token', function() { return response()->json(['token' => csrf_token()]); })->name('web_get_csrf_token');

Route::get('/mipais', function () {
    $ip = $_SERVER['REMOTE_ADDR']; // Esto contendrá la ip de la solicitud.

    // Puedes usar un método más sofisticado para recuperar el contenido de una página web con PHP usando una biblioteca o algo así
    // Vamos a recuperar los datos rápidamente con file_get_contents
    $dataArray = json_decode(file_get_contents("http://www.geoplugin.net/json.gp?ip=" . $ip));

    //var_dump($dataArray);

    dd($dataArray);
});

// Route::get('/email', function () {
//     Mail::to('elrodriguez2423@gmail.com')
//         ->send(new StudentRegistrationMailable('data'));
//     return 'mensaje enviado';
// });



Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('clients', ClientController::class);

    // Gestión de usuarios (protegida por permisos)
    Route::middleware(['permission:usuarios'])
        ->get('users', [UserController::class, 'index'])->name('users.index');
    Route::middleware(['permission:usuarios_nuevo'])
        ->get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::middleware(['permission:usuarios_nuevo'])
        ->post('users', [UserController::class, 'store'])->name('users.store');
    Route::middleware(['permission:usuarios_editar'])
        ->get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::middleware(['permission:usuarios_editar'])
        ->put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::middleware(['permission:usuarios_eliminar'])
        ->delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::resource('establishments', LocalSaleController::class);
    Route::resource('modulos', ModuloController::class);
    Route::get('modulos/permissions/{id}/add', [ModuloController::class, 'permissions'])->name('modulos_permissions');
    Route::post('modulos/permissions/store', [ModuloController::class, 'storePermissions'])->name('modulos_permissions_store');
    Route::delete('establishments/destroies/{id}', [LocalSaleController::class, 'destroy'])->name('establishment_destroies');
    Route::post('establishments/updated', [LocalSaleController::class, 'update'])->name('establishment_updated');

    Route::get(
        'inventory/product/establishment',
        [KardexController::class, 'index']
    )->name('kardex_index');

    Route::post(
        'inventory/product/sizes',
        [KardexController::class, 'kardexDeailsSises']
    )->name('kardex_sizes');

    Route::post(
        'search/person/number',
        [PersonController::class, 'searchByNumberType']
    )->name('search_person_number');

    Route::post(
        'search/person/apies',
        [PersonController::class, 'searchByNumberTypeApies']
    )->name('search_person_apies');


    Route::post(
        'save/person/update/create',
        [PersonController::class, 'saveUpdateOrCreate']
    )->name('save_person_update_create');

    Route::post(
        'search/person/full_name/number',
        [PersonController::class, 'searchByNameOrNumber']
    )->name('search_person_fullname_number');

    Route::get(
        'general/stock',
        [KardexController::class, 'generalStock']
    )->name('generalstock');



    Route::get(
        'company/show',
        [CompanyController::class, 'show']
    )->name('company_show');

    // Colores de marca de la instalación (Configuraciones → Branding).
    Route::get(
        'branding/show',
        [BrandingController::class, 'show']
    )->name('branding_show');

    Route::post(
        'branding/update',
        [BrandingController::class, 'update']
    )->name('branding_update');

    Route::post(
        'company/update_create',
        [CompanyController::class, 'updateCreate']
    )->name('company_update_create');

    Route::get(
        'company/getdata',
        [CompanyController::class, 'getdata']
    )->middleware(['auth', 'verified'])->name('datosempresa');

    Route::post(
        'company/convert_upload_certificate',
        [CompanyController::class, 'convertUploadCertificate']
    )->name('company_convert_upload_certificate');

    Route::post(
        'company/sunat/credentials',
        [CompanyController::class, 'saveSunatCredentials']
    )->name('company_save_sunat_credentials');

    Route::post(
        'company/social/networks',
        [CompanyController::class, 'saveSocialNetworks']
    )->name('company_save_social_networks');

    Route::post(
        'company/upload/images',
        [CompanyController::class, 'uploadImages']
    )->name('company_upload_images');

	Route::post(
        'user/persom/info/store',
        [PersonController::class, 'updateInfoPersonByUser']
    )->name('user_persom_info_store');

    // Ofertas Laborales (iframe configurable desde el parametro PC00001)
    Route::get('ofertas-laborales', [JobOffersController::class, 'index'])->name('job_offers');

    Route::get('parameters/list', [ParametersController::class, 'index'])->name('parameters');
    Route::get('parameters/create', [ParametersController::class, 'create'])->name('parameters_create');
    Route::post('parameters/store', [ParametersController::class, 'store'])->name('parameters_store');
    Route::get('parameters/{id}/edit', [ParametersController::class, 'edit'])->name('parameters_edit');
    Route::put('parameters/update/{id}', [ParametersController::class, 'update'])->name('parameters_update');
    Route::get('parameters/{id}/{val}/default', [ParametersController::class, 'updateDefaultValue'])->name('parameters_update_default_value_get');
    Route::post('parameters/{id}/default', [ParametersController::class, 'updateDefaultValuePost'])->name('parameters_update_default_value');

    ////////////////actualizar informacion de personas
    Route::get('person/update_information', function () {
        try {
            $user = Auth::user();

            if (!$user) {
                return redirect()->route('login');
            }

            // 1. Obtener los datos de la persona
            $person = Person::find($user->person_id);

            // 2. Obtener tipos de documento
            $identityDocumentTypes = DB::table('identity_document_type')->get();

            // 3. Consulta de Ubigeo especificando origen de columnas
            $ubigeo = District::join('provinces', 'districts.province_id', '=', 'provinces.id')
                ->join('departments', 'provinces.department_id', '=', 'departments.id')
                ->select(
                    'districts.id AS district_id',
                    'districts.name AS district_name',
                    'provinces.name AS province_name',
                    'departments.name AS department_name'
                )
                ->get();

            if ($user->hasRole('Alumno')) {
                $countries = \App\Models\Country::where('status', true)->orderBy('description')->get();

                return Inertia::render('Person/UpdateInformation', [
                    'person' => $person,
                    'identityDocumentTypes' => $identityDocumentTypes,
                    'ubigeo' => $ubigeo,
                    'countries' => $countries,
                    'peru_country_id' => \App\Models\Country::peruId(),
                    // Catalogos para que el alumno complete profesion, cargo,
                    // industria y empresa en su perfil forzado.
                    'professions' => DB::table('professions')->select('id', 'description')->orderBy('description')->get(),
                    'occupations' => DB::table('occupations')->select('id', 'description')->orderBy('description')->get(),
                    'industries' => DB::table('industries')->select('id', 'description')->orderBy('description')->get(),
                ]);
            }

            return back();

        } catch (\Throwable $e) {

            return response()->json([
                'exception' => get_class($e),
                'message'   => $e->getMessage(),
                'file'      => $e->getFile() . ':' . $e->getLine(),
                'trace'     => collect($e->getTrace())->take(3) // Muestra las primeras 3 líneas del fallo
            ], 500);
        }
    })->name('user-update-profile');


    Route::post(
        'person/update_information/store',
        [PersonController::class, 'updateInformationPerson']
    )->name('user-update-profile-store');

    Route::get('calendar/index', [CalendarController::class, 'index'])->name('calendar');

	Route::post(
        'person/birthdays',
        [PersonController::class, 'getBirthdays']
    )->name('person-birthdays');

    ///////////////META FACEBOOK WHATSAPP/////////////////

    Route::post('meta/whatsapp/message/send', [MetaController::class, 'sendMessageWhatsapp'])->name('meta_whatsapp_message_send');
});


//CERTIFICADOS AUTOMATIZACIÓN Y PRUEBAS
Route::get('/test-image/{student_id}/{certificate_id}', [WebController::class, 'testimage'])->name('test-image');

Route::post('landing/store/course-free',[WebPageController::class, 'storeCourseFree'])
    ->name('landing_store_course_free');

// Sitemap público (fallback cuando public/sitemap.xml no existe o no es accesible)
Route::get('/sitemap.xml', [\Modules\CMS\Http\Controllers\CMSController::class, 'publicSitemap'])->name('public_sitemap');

require __DIR__ . '/auth.php';
require __DIR__ . '/system.php';
