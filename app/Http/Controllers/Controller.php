<?php

namespace App\Http\Controllers;
/**
 * @OA\Info(
 * version="1.0.0",
 * title="نظام إدارة العقارات - API",
 * description="توثيق كامل لجميع مسارات النظام (المعرض العام، لوحة تحكم الإدارة، إدارة الملاك، والوسائط المتعددة)",
 * @OA\Contact(email="admin@realestate.com"),
 * @OA\License(name="Apache 2.0", url="http://www.apache.org/licenses/LICENSE-2.0.html")
 * )
 *
 * @OA\Server(
 * url=L5_SWAGGER_CONST_HOST,
 * description="خادم التطبيق الرئيسي"
 * )
 *
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="JWT",
 * description="أدخل التوكن الذي حصلت عليه بعد تسجيل الدخول لتتمكن من الوصول للمسارات المحمية"
 * )
 */
abstract class Controller
{
    //
}
