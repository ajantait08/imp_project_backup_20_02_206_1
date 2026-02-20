<?php
	session_start();
	include $_SERVER['DOCUMENT_ROOT'] . '/shared_bsd/password_config.php';

	define("COUNTRY", "US");
	define("FUNNEL", "V1");
	define("FUNNEL_NAME", "Gluco Maxum");
	//Generic approach
	//main product defines
	define("STEP1_CAMPAIGN_ID_USA", "27");
	//define("STEP1_CAMPAIGN_ID_USA_SHAVE", "5");
	define("STEP1_CAMPAIGN_ID_USA_SHAVE", "28");
	define("STEP1_CAMPAIGN_ID_CAN", "27");
	//define("STEP1_CAMPAIGN_ID_CAN_SHAVE", "5");
	define("STEP1_CAMPAIGN_ID_CAN_SHAVE", "28");

	define("STEP1_SHIPPING_ID", "5");
	//end main product defines

	//upsell1 defines
	define("STEP2_CAMPAIGN_ID_USA", "27");
	//define("STEP2_CAMPAIGN_ID_USA_SHAVE", "5");
	define("STEP2_CAMPAIGN_ID_USA_SHAVE", "28");
	define("STEP2_CAMPAIGN_ID_CAN", "27");
	//define("STEP2_CAMPAIGN_ID_CAN_SHAVE", "5");
	define("STEP2_CAMPAIGN_ID_CAN_SHAVE", "28");

	define("STEP2_SHIPPING_ID", "5");
	define("SAFE_SHIPPING_ID", "3");


	//Step1 SD
	define("STEP1_PRODUCT_NAME", "Gluco Maxum");
	define("STEP1_PRODUCT_ID_USA", "1014");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1014");
	define("STEP1_PRODUCT_ID_CAN", "1014");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1014");
	define("STEP1_PRODUCT_PRICE", "69.95");
	
	define("STEP1_PRODUCT_NAME_A", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_A", "Gluco Maxum - 2 Bottle");
	define("STEP1_PRODUCT_ID_USA_A", "1332");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_A", "1332");
	define("STEP1_PRODUCT_ID_CAN_A", "1332");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_A", "1332");
	define("STEP1_PRODUCT_PRICE_A", "119.52");
	
	define("STEP1_PRODUCT_NAME_B", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_B", "Gluco Maxum - 3 Bottles");
	define("STEP1_PRODUCT_ID_USA_B", "1334");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_B", "1334");
	define("STEP1_PRODUCT_ID_CAN_B", "1334");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_B", "1334");
	define("STEP1_PRODUCT_PRICE_B", "159.84");

	define("STEP1_PRODUCT_NAME_C", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_C", "Gluco Maxum - 5 Bottles");
	define("STEP1_PRODUCT_ID_USA_C", "1336");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_C", "1336");
	define("STEP1_PRODUCT_ID_CAN_C", "1336");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_C", "1336");
	define("STEP1_PRODUCT_PRICE_C", "198.80");

	define("STEP1_PRODUCT_NAME_D", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_D", "Gluco Maxum - 2 Bottle");
	define("STEP1_PRODUCT_ID_USA_D", "1332");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_D", "1332");
	define("STEP1_PRODUCT_ID_CAN_D", "1332");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_D", "1332");
	define("STEP1_PRODUCT_PRICE_D", "119.98");
	
	define("STEP1_PRODUCT_NAME_E", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_E", "Gluco Maxum - 3 Bottle");
	define("STEP1_PRODUCT_ID_USA_E", "1334");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_E", "1334");
	define("STEP1_PRODUCT_ID_CAN_E", "1334");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_E", "1334");
	define("STEP1_PRODUCT_PRICE_E", "213.32");
	
	define("STEP1_PRODUCT_NAME_F", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_F", "Gluco Maxum - 5 Bottles");
	define("STEP1_PRODUCT_ID_USA_F", "1336");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_F", "1336");
	define("STEP1_PRODUCT_ID_CAN_F", "1336");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_F", "1336");
	define("STEP1_PRODUCT_PRICE_F", "239.88");
	
	define("STEP1_PRODUCT_NAME_G", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_G", "Gluco Maxum - 3 Bottles");
	define("STEP1_PRODUCT_ID_USA_G", "882");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_G", "882");
	define("STEP1_PRODUCT_ID_CAN_G", "882");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_G", "882");
	define("STEP1_PRODUCT_PRICE_G", "159.34");
	
	define("STEP1_PRODUCT_NAME_H", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_H", "Gluco Maxum - 1 Bottle");
	define("STEP1_PRODUCT_ID_USA_H", "881");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_H", "881");
	define("STEP1_PRODUCT_ID_CAN_H", "881");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_H", "881");
	define("STEP1_PRODUCT_PRICE_H", "63.39");

	// Exit Popup
	define("STEP1_PRODUCT_NAME_I", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_I", "Gluco Maxum - 1 Bottle");
	define("STEP1_PRODUCT_ID_USA_I", "1013");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_I", "1013");
	define("STEP1_PRODUCT_ID_CAN_I", "1013");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_I", "1013");
	define("STEP1_PRODUCT_PRICE_I", "25.00");

	define("STEP1_PRODUCT_NAME_J", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_J", "Gluco Maxum - 6 Bottles");
	define("STEP1_PRODUCT_ID_USA_J", "1173");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_J", "1173");
	define("STEP1_PRODUCT_ID_CAN_J", "1173");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_J", "1173");
	define("STEP1_PRODUCT_PRICE_J", "149.96");


	define("STEP1_PRODUCT_NAME_K", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_K", "Gluco Maxum - 3 Bottles");
	define("STEP1_PRODUCT_ID_USA_K", "1037");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_K", "1037");
	define("STEP1_PRODUCT_ID_CAN_K", "1037");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_K", "1037");
	define("STEP1_PRODUCT_PRICE_K", "104.93");

	define("STEP1_PRODUCT_NAME_L", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_L", "Gluco Maxum - 1 Bottles");
	define("STEP1_PRODUCT_ID_USA_L", "1053");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_L", "1053");
	define("STEP1_PRODUCT_ID_CAN_L", "1053");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_L", "1053");
	define("STEP1_PRODUCT_PRICE_L", "52.46");

	//S S exit popup
	define("STEP1_PRODUCT_NAME_M", "Gluco Maxum");
	define("STEP1_PRODUCT_NAME_SUMMARY_M", "Gluco Maxum - 1 Bottle");
	define("STEP1_PRODUCT_ID_USA_M", "1323");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_M", "1323");
	define("STEP1_PRODUCT_ID_CAN_M", "1323");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_M", "1323");
	define("STEP1_PRODUCT_PRICE_M", "25.00");

	define("STEP1_PRODUCT_NAME_SUMMARY_O", "Gluco Maxum - 1 Bottle");
	define("STEP1_PRODUCT_ID_USA_O", "1373");
	define("STEP1_PRODUCT_ID_USA_HIGH_CHARGEBACK_O", "1373");
	define("STEP1_PRODUCT_ID_CAN_O", "1373");
	define("STEP1_PRODUCT_ID_CAN_HIGH_CHARGEBACK_O", "1373");
	define("STEP1_PRODUCT_PRICE_O", "25.00");

 	if(($_POST['custom_product_type'] == "J") || ($_POST['custom_product_type'] == "K") || ($_POST['custom_product_type'] == "M") || ($_POST['custom_product_type'] == "I") || ($_POST['custom_product_type'] == "L")){
		// define("STEP1_EXIT_YES_PAGE", "coq10.php");
		// Logic changed as per client said on task-152 - 08-01-2023
		define("STEP1_EXIT_YES_PAGE", "offer-6b.php");
	}else{	
		define("STEP1_EXIT_YES_PAGE", "offer-6b.php");
	}

	//define("STEP1_EXIT_YES_PAGE", "offer-6b.php");
	define("STEP1_EXIT_NO_PAGE", "offer-6b.php");

	define("STEP1_POSTBACK_HASH_USA", "GPJf");
	define("STEP1_POSTBACK_HASH_CAN", "GPJf");
	define("STEP1_POSTBACK_HASH_USA_IFRAME", "GLJb");
	define("STEP1_POSTBACK_HASH_CAN_IFRAME", "GLJb");

	define("STEP2_PRODUCT_NAME", "CoQ10");
	define("STEP2_PRODUCT_ID_USA", "1001");
	define("STEP2_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1001");
	define("STEP2_PRODUCT_ID_CAN", "1001");
	define("STEP2_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1001");
	define("STEP2_PRODUCT_PRICE", "68.64");
	define("STEP2_EXIT_YES_PAGE", "ncp.php");
	define("STEP2_EXIT_NO_PAGE", "ncp.php");

	define("STEP2_POSTBACK_HASH_USA", "GLFc");
	define("STEP2_POSTBACK_HASH_CAN", "GLFc");
	define("STEP2_POSTBACK_HASH_USA_IFRAME", "GPFi");
	define("STEP2_POSTBACK_HASH_CAN_IFRAME", "GPFi");

	define("STEP3_PRODUCT_NAME", "CoQ10");
	define("STEP3_PRODUCT_ID_USA", "1002");
	define("STEP3_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1002");
	define("STEP3_PRODUCT_ID_CAN", "1002");
	define("STEP3_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1002");
	define("STEP3_PRODUCT_PRICE", "42.90");
	define("STEP3_EXIT_YES_PAGE", "ncp.php");
	define("STEP3_EXIT_NO_PAGE", "ncp.php");

	define("STEP3_POSTBACK_HASH_USA", "GLFc");
	define("STEP3_POSTBACK_HASH_CAN", "GLFc");
	define("STEP3_POSTBACK_HASH_USA_IFRAME", "GPFi");
	define("STEP3_POSTBACK_HASH_CAN_IFRAME", "GPFi");

	define("STEP4_PRODUCT_NAME", "CoQ10");
	define("STEP4_PRODUCT_ID_USA", "994");
	define("STEP4_PRODUCT_ID_USA_HIGH_CHARGEBACK", "994");
	define("STEP4_PRODUCT_ID_CAN", "994");
	define("STEP4_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "994");
	define("STEP4_PRODUCT_PRICE", "17.16");
	define("STEP4_EXIT_YES_PAGE", "ncp.php");
	define("STEP4_EXIT_NO_PAGE", "ncp.php");

	define("STEP4_POSTBACK_HASH_USA", "GLFc");
	define("STEP4_POSTBACK_HASH_CAN", "GLFc");
	define("STEP4_POSTBACK_HASH_USA_IFRAME", "GPFi");
	define("STEP4_POSTBACK_HASH_CAN_IFRAME", "GPFi");

	//Step5 NCP
	define("STEP5_PRODUCT_NAME", "Cleanse");
	define("STEP5_PRODUCT_ID_USA", "1003");
	define("STEP5_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1003");
	define("STEP5_PRODUCT_ID_CAN", "1003");
	define("STEP5_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1003");
	define("STEP5_PRODUCT_PRICE", "48.96");
	define("STEP5_EXIT_YES_PAGE", "scm.php");
	define("STEP5_EXIT_NO_PAGE", "scm.php");

	define("STEP5_POSTBACK_HASH_USA", "GPEG");
	define("STEP5_POSTBACK_HASH_CAN", "GPDA");
	define("STEP5_POSTBACK_HASH_USA_IFRAME", "GLDs");
	define("STEP5_POSTBACK_HASH_CAN_IFRAME", "GLDS");

	//Step6 NCP
	define("STEP6_PRODUCT_NAME", "Cleanse");
	define("STEP6_PRODUCT_ID_USA", "1000");
	define("STEP6_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1000");
	define("STEP6_PRODUCT_ID_CAN", "1000");
	define("STEP6_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1000");
	define("STEP6_PRODUCT_PRICE", "30.60");
	define("STEP6_EXIT_YES_PAGE", "scm.php");
	define("STEP6_EXIT_NO_PAGE", "scm.php");

	define("STEP6_POSTBACK_HASH_USA", "GPEG");
	define("STEP6_POSTBACK_HASH_CAN", "GPDA");
	define("STEP6_POSTBACK_HASH_USA_IFRAME", "GLDs");
	define("STEP6_POSTBACK_HASH_CAN_IFRAME", "GLDS");

	//Step7 NCP
	define("STEP7_PRODUCT_NAME", "Cleanse");
	define("STEP7_PRODUCT_ID_USA", "996");
	define("STEP7_PRODUCT_ID_USA_HIGH_CHARGEBACK", "996");
	define("STEP7_PRODUCT_ID_CAN", "996");
	define("STEP7_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "996");
	define("STEP7_PRODUCT_PRICE", "12.24");
	define("STEP7_EXIT_YES_PAGE", "scm.php");
	define("STEP7_EXIT_NO_PAGE", "scm.php");

	define("STEP7_POSTBACK_HASH_USA", "GPEG");
	define("STEP7_POSTBACK_HASH_CAN", "GPDA");
	define("STEP7_POSTBACK_HASH_USA_IFRAME", "GLDs");
	define("STEP7_POSTBACK_HASH_CAN_IFRAME", "GLDS");

	//Step8 SCM
	define("STEP8_PRODUCT_NAME", "SCM");
	define("STEP8_PRODUCT_ID_USA", "997");
	define("STEP8_PRODUCT_ID_USA_HIGH_CHARGEBACK", "997");
	define("STEP8_PRODUCT_ID_CAN", "997");
	define("STEP8_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "997");
	define("STEP8_PRODUCT_PRICE", "134.01");
	define("STEP8_EXIT_YES_PAGE", "thankyou.php");
	define("STEP8_EXIT_NO_PAGE", "thankyou.php");

	define("STEP8_POSTBACK_HASH_USA", "GPEA");
	define("STEP8_POSTBACK_HASH_CAN", "GPDG");
	define("STEP8_POSTBACK_HASH_USA_IFRAME", "GLDm");
	define("STEP8_POSTBACK_HASH_CAN_IFRAME", "GLDM");

	//Step9 SCM
	define("STEP9_PRODUCT_NAME", "SCM");
	define("STEP9_PRODUCT_ID_USA", "998");
	define("STEP9_PRODUCT_ID_USA_HIGH_CHARGEBACK", "998");
	define("STEP9_PRODUCT_ID_CAN", "998");
	define("STEP9_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "998");
	define("STEP9_PRODUCT_PRICE", "74.45");
	define("STEP9_EXIT_YES_PAGE", "thankyou.php");
	define("STEP9_EXIT_NO_PAGE", "thankyou.php");

	define("STEP9_POSTBACK_HASH_USA", "GPEA");
	define("STEP9_POSTBACK_HASH_CAN", "GPDG");
	define("STEP9_POSTBACK_HASH_USA_IFRAME", "GLDm");
	define("STEP9_POSTBACK_HASH_CAN_IFRAME", "GLDM");

	//Step10 SCM
	define("STEP10_PRODUCT_NAME", "SCM");
	define("STEP10_PRODUCT_ID_USA", "999");
	define("STEP10_PRODUCT_ID_USA_HIGH_CHARGEBACK", "999");
	define("STEP10_PRODUCT_ID_CAN", "999");
	define("STEP10_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "999");
	define("STEP10_PRODUCT_PRICE", "37.22");
	define("STEP10_EXIT_YES_PAGE", "thankyou.php");
	define("STEP10_EXIT_NO_PAGE", "thankyou.php");	

	define("STEP10_POSTBACK_HASH_USA", "GPEA");
	define("STEP10_POSTBACK_HASH_CAN", "GPDG");
	define("STEP10_POSTBACK_HASH_USA_IFRAME", "GLDm");
	define("STEP10_POSTBACK_HASH_CAN_IFRAME", "GLDM");

	//Step11 Offer
	// define("STEP11_PRODUCT_NAME", "offer-6b");
	// define("STEP11_PRODUCT_ID_USA", "975");
	// define("STEP11_PRODUCT_ID_USA_HIGH_CHARGEBACK", "975");
	// define("STEP11_PRODUCT_ID_CAN", "975");
	// define("STEP11_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "975");
	// define("STEP11_PRODUCT_PRICE", "99.75");
	// define("STEP11_EXIT_YES_PAGE", "coq10.php");
	// define("STEP11_EXIT_NO_PAGE", "offer-3b.php");
	// define("STEP11_POSTBACK_HASH_USA", "");
	// define("STEP11_POSTBACK_HASH_CAN", "");
	// define("STEP11_POSTBACK_HASH_USA_IFRAME", "");
	// define("STEP11_POSTBACK_HASH_CAN_IFRAME", "");

	define("STEP11_PRODUCT_NAME", "offer-6b");
	define("STEP11_PRODUCT_ID_USA", "1338");
	define("STEP11_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1338");
	define("STEP11_PRODUCT_ID_CAN", "1338");
	define("STEP11_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1338");
	define("STEP11_PRODUCT_PRICE", "124.74");
	define("STEP11_EXIT_YES_PAGE", "ebook.php");
	define("STEP11_EXIT_NO_PAGE", "offer-3b.php");
	define("STEP11_POSTBACK_HASH_USA", "");
	define("STEP11_POSTBACK_HASH_CAN", "");
	define("STEP11_POSTBACK_HASH_USA_IFRAME", "");
	define("STEP11_POSTBACK_HASH_CAN_IFRAME", "");

	//Step12 Offer
	// define("STEP12_PRODUCT_NAME", "offer-3b");
	// define("STEP12_PRODUCT_ID_USA", "978");
	// define("STEP12_PRODUCT_ID_USA_HIGH_CHARGEBACK", "978");
	// define("STEP12_PRODUCT_ID_CAN", "978");
	// define("STEP12_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "978");
	// define("STEP12_PRODUCT_PRICE", "49.89");
	// define("STEP12_EXIT_YES_PAGE", "coq10.php");
	// define("STEP12_EXIT_NO_PAGE", "coq10.php");
	// define("STEP12_POSTBACK_HASH_USA", "");
	// define("STEP12_POSTBACK_HASH_CAN", "");
	// define("STEP12_POSTBACK_HASH_USA_IFRAME", "");
	// define("STEP12_POSTBACK_HASH_CAN_IFRAME", "");

	define("STEP12_PRODUCT_NAME", "offer-3b");
	define("STEP12_PRODUCT_ID_USA", "1339");
	define("STEP12_PRODUCT_ID_USA_HIGH_CHARGEBACK", "1339");
	define("STEP12_PRODUCT_ID_CAN", "1339");
	define("STEP12_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "1339");
	define("STEP12_PRODUCT_PRICE", "62.37");
	define("STEP12_EXIT_YES_PAGE", "ebook.php");
	define("STEP12_EXIT_NO_PAGE", "ebook.php");
	define("STEP12_POSTBACK_HASH_USA", "");
	define("STEP12_POSTBACK_HASH_CAN", "");
	define("STEP12_POSTBACK_HASH_USA_IFRAME", "");
	define("STEP12_POSTBACK_HASH_CAN_IFRAME", "");

	

	define("STEP13_PRODUCT_NAME", "ebook");
	define("STEP13_PRODUCT_ID_USA", "3105");
	define("STEP13_PRODUCT_ID_USA_HIGH_CHARGEBACK", "3105");
	define("STEP13_PRODUCT_ID_CAN", "3105");
	define("STEP13_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "3105");
	define("STEP13_PRODUCT_PRICE", "19.93");
	define("STEP13_EXIT_YES_PAGE", "coq10.php");
	define("STEP13_EXIT_NO_PAGE", "coq10.php");

	define("STEP13_POSTBACK_HASH_USA", "");
	define("STEP13_POSTBACK_HASH_CAN", "");
	define("STEP13_POSTBACK_HASH_USA_IFRAME", "");
	define("STEP13_POSTBACK_HASH_CAN_IFRAME", "");

	//end upsell1 defines

	//Safe Insure Shipping defines
	define("SAFE_PRODUCT_NAME", "SafeInsureShip");
	define("SAFE_PRODUCT_ID_USA", "736");
	define("SAFE_PRODUCT_ID_USA_HIGH_CHARGEBACK", "736");
	define("SAFE_PRODUCT_ID_CAN", "736");
	define("SAFE_PRODUCT_ID_CAN_HIGH_CHARGEBACK", "736");
	define("SAFE_PRODUCT_PRICE", "4.95");
	define("SAFE_EXIT_YES_PAGE", "thankyou.php");
	define("SAFE_EXIT_NO_PAGE", "thankyou.php");

	define("SAFE_POSTBACK_HASH_USA", "GPGk");
	define("SAFE_POSTBACK_HASH_CAN", "GPGk");
	define("SAFE_POSTBACK_HASH_USA_IFRAME", "GLGe");
	define("SAFE_POSTBACK_HASH_CAN_IFRAME", "GLGe");

	//end upsell2 defines
	//End Generic Approach

	//Maximum Retry Count per upsell + SafeInsureShip
	define("MAXIMUM_RETRY_COUNT_PER_UPSELL","5"); //************** WARNING: DO NOT MAKE MORE THAN 5 *****************************
	//End

    


   
?>
