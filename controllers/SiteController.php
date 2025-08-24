<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            // Access control
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'logout', 'contact', 'about'], // actions to protect
                'rules' => [
                    [
                        'actions' => ['index', 'contact', 'about', 'logout'],
                        'allow' => true,
                        'roles' => ['@'], // only logged-in users
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    // Redirect to login page if not authenticated
                    return Yii::$app->response->redirect(['site/login']);
                },
            ],

            // Verb filter for logout
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    // Dashboard / home page
    public function actionIndex()
    {
        return $this->render('index');
    }

    // Login action
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome(); // already logged in
        }

        $this->layout = 'login'; // use minimal login layout

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack(); // redirect to previous page or dashboard
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    // Logout action
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['site/login']); // always redirect to login after logout
    }

    // Contact page
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');
            return $this->refresh();
        }
        return $this->render('contact', ['model' => $model]);
    }

    // About page
    public function actionAbout()
    {
        return $this->render('about');
    }
}
