<?php

namespace Database\Seeders;

use App\Models\Content;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         Content::create([
            'subsection_id'=>1 ,
            'paragraph_title' =>[
                'en'=>'OurVision',
                'ar'=>'رؤيتنا'
            ],
            'description' => [
                'en'=>'We seek to become a leading provider of communications and information services and gain customer loyalty and confidence of the community and contribute to improve and facilitate the lives of all partners',
                'ar'=>'نسعى لنكون شركة رائدة في تقديم خدمات الاتصالات والمعلومات وكسب ولاء الزبون وثقة المجتمع والمساهمة في تحسين وتسهيل حياة جميع الشركاء'
                ],
        ]);

         Content::create([
            'subsection_id'=>1 ,
            'paragraph_title' =>[ 
                'en'=>'OurMission',
                'ar'=>'رسالتنا'
            ],
            'description' => [
                'en'=>"Syria Telecom works to be the best in providing telecommunication and information services in Syria through:\nProviding comprehensive services and advanced integrated solutions for telecommunication and information services at the country level with high quality and competitive prices.\nTo reach out to customers in different segments, meet their needs and maintain their satisfaction\nTo invest in building capacity, knowledge and skills and to promote creativity, innovation and teamwork in various sectors of the company.",
                'ar'=>"تعمل السورية للاتصالات لتكون الافضل في تقديم خدمات الاتصالات والمعلومات في سورية من خلال:\nتقديم الخدمات الشاملة والحلول المتكاملة المتطورة لخدمات الاتصالات والمعلومات على مستوى القطر بجودة عالية واسعار منافسة. /nالتوجه نحو الزبائن في مختلف شرائحهم وتلبية احتياجاتهم والحفاظ على رضاهم \nالاستثمار في بناء القدرات والمعرفة والمهارات وتعزيز التوجه نحو الابداع والابتكار والعمل الجماعي في مختلف قطاعات الشركة"
                ],
        ]);

        Content::create([
            'subsection_id'=>1 ,
            'paragraph_title' =>[ 
                'en'=>'OurValus',
                'ar'=>'قيمنا'
            ],
            'description' => [
                'en'=>"Excellence \nLoyalty \nIntegrity \nSocial Responsibility",
                'ar' => "التمييز\nالنزاهة\nالولاء\nالمسؤولية الاجتماعية"
                ],
        ]);

        //HR
        Content::create([
            'subsection_id'=>2 ,
            'paragraph_title' =>[ 
                'en'=>'HR',
                'ar'=>'إدارة الموارد البشرية'
            ],
            'description' => [
                'en'=>"The Department is concerned with developing and developing the company's human resources policies in terms of recruitment, training, and professional development of employees to serve the basic objectives of the company and society in Syria.\nThe development and training of staff is one of the basic pillars for the development of the company's work and keeping pace with changes at the administrative and technical level. This is done through the training and development department within the company or in cooperation with outside institutes and centers.The company is interested in its employees through a package of features and incentives (a telephone line reformer, transport insurance for work ....)",
                'ar' => "تهتم الإدارة بوضع وتطوير سياسات الشركة الخاصة بالكادر البشري من حيث الاستقطاب , التوظيف , التدريب وتطوير المسيرة المهنية للموظفين بما يخدم الأهداف الأساسية للشركة والمجتمع في سورية.\ىتطوير وتدريب الموظفين احد الركائز الأساسية لتطوير عمل الشركة ومواكبة التغيرات على المستوى الإداري والفني , ويتم ذلك من خلال مديرية التدريب والتطوير ضمن الشركة أو بالتعاون مع معاهد و مراكز خارجية.\ىتهتم الشركة بالموظفين لديها من خلال حزمة من الميزات والحوافز (خط هاتفي مصلحي، تأمين وسائط النقل للعمل....)"
                ],
        ]);

        Content::create([
            'subsection_id'=>2,
            'paragraph_title' =>[ 
                'en'=>'The system of work and employees',
                'ar'=>'انظمة الشركة السورية للاتصالات'
            ],
            'description' => [
                'en'=>"Telecommunications Law\nBylaws of the Syrian Telecommunications Company\nLabor and Employee Regulations\nSchedule of Violations and Penalties\nDecision Amending the Minimum and Maximum Wages",
                'ar' => "قانون الاتصالات\nالنظام الأساسي للشركة السورية للاتصالات\nنظام العمل والعاملين\nجدول المخالفات والجزاءات\nقرار تعديل الحد الأدنى والحد الأعلى للأجور"
                ],
        ]);

        Content::create([
            'subsection_id'=>3 ,
            'paragraph_title' =>[ 
                'en'=>'FTTX project implementation follow-up workshop in Damascus',
                'ar'=>'ورشة عمل تتبع تنفيذ مشروع FTTX في دمشق'
            ],
            'description' => [
                'en'=>"In the presence of the General Manager of the Syrian Telecommunications Company, Eng. Saif Al-Din Al-Hassan, a workshop was held today to follow up on the implementation of the FTTX project in Damascus. The workshop addressed several topics, most notably: - Following up on the implementation of the FTTX project in Damascus to date. - Training center staff on the reservation, allocation, and installation processes for the FTTX service. - Addressing the gaps and difficulties facing the project implementation. - Participants also presented their contributions, suggestions, and questions.",
                'ar' => "بحضور السيد المدير العام للشركة السورية للاتصالات المهندس سيف الدين الحسن أقيمت اليوم ورشة عمل حول تتبع تنفيذ مشروعFTTX في دمشق. تناولت الورشة عدة محاور أبرزها: - تتبع تنفيذ مشروع FTTX في دمشق حتى اليوم. - تدريب العاملين في المراكز على عمليات الحجز والتخصيص والتركيب لخدمة الـ FTTX. - استدراك الثغرات والصعوبات التي واجهت تنفيذ المشروع. - كما قام المشاركون بتقديم مداخلاتهم واقتراحاتهم وطرح تساؤلاتهم."
                ],
                'date'=>'2023-05-28'
        ]);

        Content::create([
            'subsection_id'=>3 ,
            'paragraph_title' =>[ 
                'en'=>'The Companys Annual Conference',
                'ar'=>'المؤتمر السنوي للشركة'
            ],
            'description' => [
                'en'=>"The Minister of Telecommunications and Technology, Eng. Iyad Al-Khatib, inaugurated the annual conference of the Syrian Telecom Company to evaluate and assess the company's performance over the past year and outline its future plans for the current year. The conference was attended by the Chairman of the Board of Directors, Dr. Ragheed Qassoua, the General Manager of the Syrian Telecom Company, Eng. Saif Al-Din Al-Hassan, and the directors of the telecommunications branches in the governorates. During his opening speech, the Minister stressed the need to preserve the company's material and human resources and increase revenues by maintaining and improving the quality of services and restoring destroyed centers to service. During the conference, the General Manager of the Syrian Telecom Company confirmed that the company's strategy for the coming years has been developed through a document based on the vision, mission, and values of the Syrian Telecom Company, identifying strengths and weaknesses. The main strategic objectives and a list of projects linked to these objectives were set to be implemented during the next phase. Interventions from the directors of departments and branches were heard to shed light on the difficulties facing the company in implementing its plans and to offer suggestions and solutions to avoid obstacles in 2023.",
                'ar' => "افتتح وزير الاتصالات والتقانة المهندس إياد الخطيب المؤتمر السنوي للشركة السورية للاتصالات لتقييم وتقويم أعمال الشركة خلال العام الماضي، ورسم خططها المستقبلية للعام الحالي، وذلك بحضور رئيس مجلس الإدارة الدكتور رغيد قصوعة والسيد المدير العام للشركة السورية للاتصالات المهندس سيف الدين الحسن ومدراء فروع الاتصالات في المحافظات. وخلال كلمته الافتتاحية أكد السيد الوزير على ضرورة الحفاظ على موارد الشركة المادية والبشرية وزيادة الإيرادات من خلال المحافظة على جودة الخدمات وتحسينها وإعادة المراكز المدمرة إلى الخدمة. فيما أكد السيد المدير العام للشركة السورية للاتصالات خلال المؤتمر أنه تم وضع استراتيجية الشركة للأعوام القادمة من خلال وثيقة تعتمد على الرؤية والرسالة والقيم الخاصة بالسورية للاتصالات وتحديد نقاط القوة والضعف. ووضع الأهداف الاستراتيجية الرئيسية وقائمة المشاريع المرتبطة بهذه الأهداف ليصار إلى تنفيذها خلال المرحلة القادمة، وتم الاستماع إلى مداخلات السادة مدراء الإدارات والفروع لإلقاء الضوء على الصعوبات التي تعترض الشركة في تنفيذ خططها والاقتراحات والحلول لتفادي المعوقات في ال 2023 ."
                ],
                'date'=>'2023-01-26'
        ]);

        Content::create([
            'subsection_id'=>3 ,
            'paragraph_title' =>[ 
                'en'=>'Opening of a workshop entitled "FTTX Program, a parallel to the CCBS Program"',
                'ar'=>'افتتاح ورشة عمل بعنوان برنامج ال FTTX الرديف لبرنامج CCBS'
            ],
            'description' => [
                'en'=>"Opening of a workshop entitled the FTTX program, a parallel program to the CCBS program, to support the issue of following up on FTTX service subscribers’ requests. The session was opened under the supervision of the Commercial Administration and attended by the commercial and technical departments and communications branches in Damascus, Rural Damascus, Quneitra, Daraa, and Sweida.",
                'ar' => "افتتاح ورشة عمل بعنوان برنامج ال FTTX الرديف لبرنامج CCBS لدعم موضوع متابعة طلبات مشتركي خدمة FTTX حيث افتتحت الدورة بإشراف الإدارة التجارية وحضور الدوائر التجارية والفنية وفروع الاتصالات في كل من دمشق وريف دمشق والقنيطرة ودرعا والسويداء"
                ],
                'date'=>'2023-02-16'
        ]);

        Content::create([
            'subsection_id'=>3 ,
            'paragraph_title' =>[ 
                'en'=>'Honoring mothers at the Syrian Telecommunications Company',
                'ar'=>'تكريم الأمهات في الشركة السورية للاتصالات'
            ],
            'description' => [
                'en'=>"Under the kind patronage of the Executive Director General of the Syrian Telecommunications Company, Eng. Saif Al-Din Al-Hassan, a number of working mothers and families of martyrs were honored in the presence of: Comrade Adnan Al-Tuto, Head of the Damascus Workers Union, Comrade Samia Baloul, Member of the First Services Division Leadership, Riq Louas Ahmed, Head of the Electricity and Communications Workers Union Office, Comrades Amin and members of the First Telephone Division Leadership, the Chairman and members of the Trade Union Committee in the Administration, and Directors of the Central Departments and Directorates in the Company. The ceremony included welcoming speeches to the honored sisters and praise for the role of women in building the nation and raising a generation that believes in and defends its homeland. The importance of these occasions in strengthening the social aspect in public institutions and companies was emphasized. At the end of the ceremony, commemorative gifts were distributed to the honorees. During the event, and with a kind gesture from the General Federation of Damascus Workers' Unions, two certificates of thanks and appreciation were presented to Comrade Evelyn Fandy, Secretary of the First Telephone Division, and Comrade Bashir Abdul Rahman, Head of the Trade Union Committee, for their efforts and cooperation in serving work and workers.",
                'ar' => "برعاية كريمة من السيد المدير العام التنفيذي للشركة السورية للاتصالات المهندس سيف الدين الحسن تم تكريم عدد من الأمهات العاملات و ذوات الشهداء بحضور : الرفيق عدنان الطوطو رئيس اتحاد عمال دمشق ، الرفيقة سمية بلول عضو قيادة شعبة الخدمات الأولى ،الريق لؤس أحمد رئيس مكتب نقابة عمال الكهرباء و الاتصالات ، والرفاق أمين وأعضاء قيادة فرقة الهاتف الأولى ، السادة رئيس و أعضاء اللجنة النقابية في الإدارة ، ومدراء الإدارات والمديريات المركزية في الشركة. وقد تخلل الحفل كلمات ترحيبية بالأخوات المكرمات وإشادة بدور المرأة في بناء الوطن وتنشئة الجيل المؤمن بوطنه والمدافع عنه ، كما تم التأكيد على أهمية هذه المناسبات في تعزيز الجانب الاجتماعي في المؤسسات والشركات العامة. وفي ختام الحفل تم توزيع هدايا تذكارية للمكرمات ، كما تم خلال الفعالية وبلفنة كريمة من الاتحاد العام لنقابات عمال دمشق تقديم شهادتي شكر وتقدير لكل من الرفيقة ايفلين فندي أمين فرقة الهاتف الأولى و الرفيق بشير عبد الرحمن رئيس اللجنة النقابية لجهودهم وتعاونهم في خدمة العمل و العاملين"
                ],
                'date'=>'2022-03-29'
        ]);

        Content::create([
            'subsection_id'=>3 ,
            'paragraph_title' =>[ 
                'en'=>'Syrian Telecom participates in Technotex exhibition',
                'ar'=>'السورية للاتصالات تشارك بمعرض تكنوتكس'
            ],
            'description' => [
                'en'=>"Syrian Telecom is honored to invite you to visit its pavilion at the TechnoTex 2021 exhibition, specialized in technology, alternative energy solutions, and electronic payment, from 10/13/2021 to 10/16/2021 at the Damascus Fairgrounds, Hall H2, Stand No. B1. Visiting hours are daily from 4 pm to 9 pm.",
                'ar' => "تتشرف السورية للاتصالات بدعوتكم لزيارة جناحها في المعرض التخصصي بالتكنولوجيا وحلول الطاقة البديلة والدفع الالكتروني TechnoTex تكنوتكس 2021 في الفترة من 13/10/2021 ولغاية 16/10/2021 في مدينة المعارض بدمشق القاعة /H2/ الجناح رقم /B1/، علماً أن أوقات الزيارة يومياً من الساعة 4 عصراً وحتى الساعة 9 ليلا."
                ],
                'date'=>'2021-12-10'
        ]);

        //Add To SocialResponsibility->id 4

        Content::create([
            'subsection_id'=>4 ,
            'paragraph_title' =>[ 
                'en'=>'Syrian Telecom honors the children of its employees who excelled in middle and high school exams.',
                'ar'=>'السورية للاتصالات تكرم أبناء موظفيها المتفوقين في الشهادتين الإعدادية والثانوية'
            ],
            'description' => [
                'en'=>"In line with its commitment to social responsibility towards its employees, Syrian Telecom is honoring the children of employees who excelled in middle and high school by offering a 30,000 Syrian pound free landline to any student of their choice, wishing them continued success and excellence.",
                'ar' => "انطلاقاً  من التزامها بمسؤوليتها الاجتماعية تجاه موظفيها، السورية للاتصالات تكرم أبناء العاملين المتفوقين في الشهادتين الإعدادية والثانوية بتغذية أي خط ارضي يختاره الطالب بمبلغ 30 ألف ليرة سورية، وتتمنى لهم  النجاح والتفوق دائما."
                ],
                'date'=>'2020-09-06'
        ]);

        Content::create([
            'subsection_id'=>4 ,
            'paragraph_title' =>[ 
                'en'=>'We are one blood',
                'ar'=>'دمنا واحد'
            ],
            'description' => [
                'en'=>"In keeping with its social responsibility towards the nation and society, the Syrian Telecommunications Company organized an event to coincide with the April holidays, during which a number of the company's employees went to the blood bank to donate their blood, out of their belief, and that of the company, in the unity of precious Syrian blood.",
                'ar' => "التزاماً منها بمسؤوليتها الاجتماعية تجاه الوطن والمجتمع، نظمّت الشركة السورية للاتصالات بالتزامن مع أعياد نيسان فعالية قام خلالها عددٌ من موظفي الشركة بالتوجه إلى بنك الدم للتبرع بدمائهم، إيماناً منهم ومن الشركة بوحدة الدم السوري الغالي ."
                ],
                'date'=>'2019-04-16'
        ]);

        Content::create([
            'subsection_id'=>4 ,
            'paragraph_title' =>[ 
                'en'=>'Syrian Telecom honors outstanding children of its employees',
                'ar'=>'السورية للاتصالات تكرم أبناء عامليها المتفوقين'
            ],
            'description' => [
                'en'=>"In appreciation of their efforts, the Syrian Telecommunications Company honored 210 outstanding students, sons and daughters of employees, who had completed their secondary and preparatory school exams this year. The company presented symbolic cash gifts worth 15,000 Syrian pounds as a small token of appreciation for their efforts.",
                'ar' => "تقديراً لجهودهم التي بذلوها، قامت الشركة السورية للاتصالات بتكريم 210 طالب وطالبة من أبناء العاملين المتفوقين في الشهادتين الثانوية العامة والإعدادية لهذا العام، حيث اهدت الشركة هدايا مالية رمزية بقيمة 15000 ألف كسلفة على الهاتف الثابت كتقدير بسيط من السورية للاتصالات لهم."
                ],
                'date'=>'2017-08-15'
        ]);

        //FAQS id=5

        Content::create([
            'subsection_id'=>4 ,
            'paragraph_title' =>[ 
                'en'=>'How can I get a good service when subscribing to ADSL internet service?',
                'ar'=>'كيف يمكنني الحصول على خدمة جيدة عند الاشتراك بخدمة انترنت تراسل ADSL؟'
            ],
            'description' => [
                'en'=>"In order to get a good service when you subscribe to Tarasul Internet, please follow the instructions below:\nMaintain the document containing the settings where it is considered an official document in case of loss of this document the owner should exclusively consult the contracts section in order to obtain the settings\nKeep the telephone line from the case to the router from the electrical network and the sources of electricity.\nEnsure the integrity of the connections in and out of the filter and no oxidation on them.\nConnect the filter outputs correctly so that the PHONE output to the phone and the DSL output to the router.\nMake sure the settings are entered correctly.\nThere is no malfunction in the router feed, the presence of any change in the value of the feed voltage leads to malfunction in the performance of the router\nIf there is a problem with the service, the following simple experiments can be performed after confirming the previous steps:\nConnect the telephone line directly to the router without a filter, phone, or other devices on the line. The return of service in this case means a malfunction of the filter or the network between the filter and the telephone.\nReplace the router with the feeder with another router in service without having to change its settings. The return of service in this case means a problem with the router or its feeder.\nIf the problem persists, please contact technical support of Tarasul provider  on 100 ext 2\nso the staff can handle the problem .",
                'ar' => "للحصول على خدمة جيدة عند اشتراككم بخدمة انترنت تراسل ADSL  يرجى اتباع التعليمات التالية :\nالمحافظة على الوثيقة التي تحتوي على الإعدادات حيث تعتبر وثيقة رسمية وفقدان هذه الوثيقة يستوجب مراجعة صاحب العلاقة حصراً لقسم العقود من أجل الحصول على الإعدادات.\nأن يكون الخط الهاتفي الواصل من العلبة وحتى جهاز الراوتر ذو نوعية جيدة حتى لايؤدي إلى تخامد وضياع في الإشارة.\nإبعاد الخط الهاتفي الواصل من العلبة وحتى جهاز الراوتر عن الشبكة الكهربائية ومصادر التيار الكهربائي.\nالتأكد من سلامة الوصلات الداخلة والخارجة من الفيلتر وعدم وجود أكسدة عليها.\nوصل مخارج الفيلتر بشكل صحيح بحيث يكون المخرج PHONE إلى الهاتف والمخرج DSL إلى الراوتر.\nالتأكد من إدخال الإعدادات بشكل صحيح .\nعدم وجود خلل في تغذية الراوتر فوجود أي تغير في قيمة جهد التغذية يؤدي إلى خلل في أداء الراوتر.\nفي حال ظهور مشكلة بالخدمة يمكن القيام بالتجارب البسيطة التالية بعد التأكد من الخطوات السابقة:\nوصل الخط الهاتفي بشكل مباشر مع الراوتر دون وجود فلتر أو جهاز هاتف أو أي أجهز أخرى على الخط. وعودة الخدمة في هذه الحالة تعني وجود عطل في الفلتر أو في الشبكة بين الفلتر والهاتف.\nاستبدال الراوتر مع وحدة التغذية براوتر آخر موجود بالخدمة دون الحاجة لتغيير إعداداته . وعودة الخدمة في هذه الحالة تعني وجود مشكلة في الراوتر أو وحدة التغذية الخاصة به.   \nعند استمرار المشكلة يرجى  الاتصال بالدعم الفني لمزود تراسل  على الرقم 100 تحويلة 2 ليقوم الكادر المختص بمعالجة العطل وإعادة الخدمة إلى وضعها الطبيعي."
                ]
        ]);

        Content::create([
            'subsection_id'=>4 ,
            'paragraph_title' =>[ 
                'en'=>'are there any free local calls for subscribers  in each phone cycle? ',
                'ar'=>' ما هي المكالمات المجانية المقدمة للمشتركين في كل دورة هاتفية؟'
            ],
            'description' => [
                'en'=>"120 free local calls 10 free national minutes",
                'ar' => "(120  مكالمة محلية مجانية 10  دقائق قطرية مجانية.) شهريا "
                ]
        ]);

        Content::create([
            'subsection_id'=>4 ,
            'paragraph_title' =>[ 
                'en'=>'What are the ownership transfer fees and the required documents ?',
                'ar'=>' ما هي رسوم التنازل. وما هي الثبوتيات والأوراق المطلوبة ؟'
            ],
            'description' => [
                'en'=>" S.p  the  invoice is printed on request. It is paid by the applicant. /500/  ownership transfer himself زIMSELF\nThe file 750 s.p to be paid cash at  Syrian Telecom Company\nSyrian Red Crescent stamp: 25 SP\nFinancial stamp: 20 SP as a  pledge\nFinancial stamp: 250 SP\nGovernorate fee: 100sp\nMartyr stamp: 25 SP\nwar effort stamp : 50 SP",
                'ar' => "أجر التنازل:\n5000 ل.س.  اعتباراً من 2022/6/1\n ويتم طباعة فاتورة عند الطلب ليتم تسديدها من قبل صاحب العلاقة.\n- ثمن الإضبارة:  750  ل.س تدفع نقداً في الشركة السورية للاتصالات\n- طابع الهلال الأحمر السوري: 25   ل.س\n- طابع مالي:  20 ل.س للتعهد\n- طابع مالي:  250 ل.س تلصق على العقد\n- رسم محافظة: 100  ل.س\n- طابع الشهيد: 25  ل.س\n- طابع مجهود حربي: 50 ل.س"
                ]
        ]);


        

    //Customer Service Centers {Damascus}
    $entries = [
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن الجلاء',
            'paragraph_title_en' => 'Jalaa Customer Service Center',
            'phone' => '3399991',
            'email' => 'dam-jlaa@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن المهاجرين',
            'paragraph_title_en' => 'Mohajreen Customer Service Center',
            'phone' => '3799991',
            'email' => 'dam-mohagren@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن النصر',
            'paragraph_title_en' => 'Nasr Customer Service Center',
            'phone' => '2399991',
            'email' => 'dam-nassr@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن الميدان',
            'paragraph_title_en' => 'Midan Customer Service Center',
            'phone' => '8899991',
            'email' => 'dam-medan@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن كفر سوسة',
            'paragraph_title_en' => 'Kafar Souseh Customer Service Center',
            'phone' => '2199991',
            'email' => 'dam-kafersosah@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن ركن الدين',
            'paragraph_title_en' => 'Rukn Al Din Customer Service Center',
            'phone' => '2799991',
            'email' => 'dam-roknalden@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن برزة و القابون',
            'paragraph_title_en' => 'Barzeh and Qaboun Customer Service Center',
            'phone' => '5199991',
            'email' => 'dam-kabon@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن المزة',
            'paragraph_title_en' => 'Mazzeh Customer Service Center',
            'phone' => '6199991',
            'email' => 'dam-mazah@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن دمر',
            'paragraph_title_en' => 'Dummar Customer Service Center',
            'phone' => '3199991',
            'email' => 'dam-domar@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن باب شرقي',
            'paragraph_title_en' => 'Bab Sharqi Customer Service Center',
            'phone' => '5499991',
            'email' => 'dam-babsharky@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن اليرموك',
            'paragraph_title_en' => 'Yarmouk Customer Service Center',
            'phone' => '6306001',
            'email' => 'dam-jobar-yarmok@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن بغداد',
            'paragraph_title_en' => 'Baghdad Customer Service Center',
            'phone' => '4499991',
            'email' => 'dam-baghdad@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن الدويلعة',
            'paragraph_title_en' => 'Dweila Customer Service Center',
            'phone' => '4740060',
            'email' => 'dam-jobar-dwelaa@syriantelecom.sy',
        ],
        [
            'paragraph_title_ar' => 'مركز خدمات زبائن جوبر',
            'paragraph_title_en' => 'Jobar Customer Service Center',
            'phone' => '0',
            'email' => '',
        ],
    ];

    foreach ($entries as $entry) {
        Content::create([
            'subsection_id' => 6,
            'paragraph_title' => [
                'en' => $entry['paragraph_title_en'],
                'ar' => $entry['paragraph_title_ar'],
            ],
            'branch' => 'Damascus',
            'email' => $entry['email'],
            'phone_number' => $entry['phone'],
        ]);
    }


    //Customer Service Centers {RifDimashq}
    $entries = [
        ['paragraph_title_ar' => 'مركز خدمات الزبائن معرونة', 'paragraph_title_en' => 'maroonah Service Center', 'phone' => '5907991', 'email' => 'rdam-maroonah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن ضاحية قدسيا', 'paragraph_title_en' => 'daqudsaiya Service Center', 'phone' => '3449991', 'email' => 'rdam-daqudsaiya@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن الديماس', 'paragraph_title_en' => 'deemas Service Center', 'phone' => '3915991', 'email' => 'rdam-deemas@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن الزبداني', 'paragraph_title_en' => 'zabadani Service Center', 'phone' => '7185000', 'email' => 'rdam-zabadani@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن قلعة جندل', 'paragraph_title_en' => 'jandal Service Center', 'phone' => '6717991', 'email' => 'rdam-jandal@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن كناكر', 'paragraph_title_en' => 'kanaker Service Center', 'phone' => '6859991', 'email' => 'rdam-kanaker@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن جيرود', 'paragraph_title_en' => 'Jerood Service Center', 'phone' => '7719991', 'email' => 'rdam-Jerood@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن حفير الفوقا', 'paragraph_title_en' => 'hafeerfoqa Service Center', 'phone' => '5980991', 'email' => 'rdam-hafeerfoqa@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن عين التينة', 'paragraph_title_en' => 'ein.atteenah Service Center', 'phone' => '7760991', 'email' => 'rdam-ein.atteenah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن عين الفيجة', 'paragraph_title_en' => 'ein.al-feejah Service Center', 'phone' => '3819991', 'email' => 'rdam-ein.al-feejah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن دير علي', 'paragraph_title_en' => 'deirali Service Center', 'phone' => '6940991', 'email' => 'rdam-deirali@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن رأس المعرة', 'paragraph_title_en' => 'rasmarrah Service Center', 'phone' => '7232991', 'email' => 'rdam-rasmarrah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن رخلة', 'paragraph_title_en' => 'rakhlah Service Center', 'phone' => '6836991', 'email' => 'rdam-rakhlah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن رنكوس', 'paragraph_title_en' => 'rankoos Service Center', 'phone' => '5960991', 'email' => 'rdam-rankoos@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن عرنة', 'paragraph_title_en' => 'urnah Service Center', 'phone' => '6715991', 'email' => 'rdam-urnah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن كفر حور', 'paragraph_title_en' => 'kafr.hawar Service Center', 'phone' => '6861991', 'email' => 'rdam-kafr.hawar@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن جديدة عرطوز', 'paragraph_title_en' => 'j.artooz Service Center', 'phone' => '6819991', 'email' => 'rdam-j.artooz@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن التل', 'paragraph_title_en' => 'tal Service Center', 'phone' => '5919991', 'email' => 'rdam-tal@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن معضمية الشام', 'paragraph_title_en' => 'Madamiat.sham Service Center', 'phone' => '6249991', 'email' => 'rdam-m.sham@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن دير عطية', 'paragraph_title_en' => 'deiratiyah Service Center', 'phone' => '7839991', 'email' => 'rdam-deiratiyah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن حينة', 'paragraph_title_en' => 'hinah Service Center', 'phone' => '6880991', 'email' => 'rdam-hinah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن زاكية', 'paragraph_title_en' => 'zakiah Service Center', 'phone' => '6931991', 'email' => 'rdam-zakiah@syriantelecom.sy'],
        ['paragraph_title_ar' => 'مركز خدمات الزبائن سبينة', 'paragraph_title_en' => 'sbeinah Service Center', 'phone' => '8299991', 'email' => 'rdam-sbeinah@syriantelecom.sy'],
    ];

    foreach ($entries as $entry) {
        Content::create([
            'subsection_id' => 6,
            'paragraph_title' => [
                'en' => $entry['paragraph_title_en'],
                'ar' => $entry['paragraph_title_ar'],
            ],
            'branch' => 'RifDimashq',
            'email' => $entry['email'],
            'phone_number' => $entry['phone'],
        ]);
    }

    //Important Numbers

        $entries = [
    ['country_ar' => 'آلاسكا', 'country_en' => 'Alaska', 'capital_ar' => 'جيونو', 'capital_en' => 'Juneau', 'phone' => '001'],
    ['country_ar' => 'آيسلندا', 'country_en' => 'Iceland', 'capital_ar' => 'ريكيافيك', 'capital_en' => 'Reykjavik', 'phone' => '00354'],
    ['country_ar' => 'أذربيجان', 'country_en' => 'Azerbaijan', 'capital_ar' => 'باكو', 'capital_en' => 'Baku', 'phone' => '00994'],
    ['country_ar' => 'أرمينيا', 'country_en' => 'Armenia', 'capital_ar' => 'يريفان', 'capital_en' => 'Yerevan', 'phone' => '00374'],
    ['country_ar' => 'أوزبكستان', 'country_en' => 'Uzbekistan', 'capital_ar' => 'طشقند', 'capital_en' => 'Tashkent', 'phone' => '00998'],
    ['country_ar' => 'أفغانستان', 'country_en' => 'Afghanistan', 'capital_ar' => 'كابل', 'capital_en' => 'Kabul', 'phone' => '0093'],
    ['country_ar' => 'ألبانيا', 'country_en' => 'Albania', 'capital_ar' => 'تيرانا', 'capital_en' => 'Tirana', 'phone' => '00355'],
    ['country_ar' => 'الأردن', 'country_en' => 'Jordan', 'capital_ar' => 'عمان', 'capital_en' => 'Amman', 'phone' => '00962'],
    ['country_ar' => 'الإمارات', 'country_en' => 'United Arab Emirates', 'capital_ar' => 'أبو ظبي', 'capital_en' => 'Abu Dhabi', 'phone' => '00971'],
    ['country_ar' => 'أندونيسيا', 'country_en' => 'Indonesia', 'capital_ar' => 'جاكرتا', 'capital_en' => 'Jakarta', 'phone' => '0062'],
    ['country_ar' => 'أورغواي', 'country_en' => 'Uruguay', 'capital_ar' => 'مونتيفيديو', 'capital_en' => 'Montevideo', 'phone' => '00598'],
    ['country_ar' => 'إيران', 'country_en' => 'Iran', 'capital_ar' => 'طهران', 'capital_en' => 'Tehran', 'phone' => '0098'],
    ['country_ar' => 'باكستان', 'country_en' => 'Pakistan', 'capital_ar' => 'إسلام أباد', 'capital_en' => 'Islamabad', 'phone' => '0092'],
    ['country_ar' => 'البحرين', 'country_en' => 'Bahrain', 'capital_ar' => 'المنامة', 'capital_en' => 'Manama', 'phone' => '00973'],
    ['country_ar' => 'البرازيل', 'country_en' => 'Brazil', 'capital_ar' => 'برازيليا', 'capital_en' => 'Brasilia', 'phone' => '0055'],
    ['country_ar' => 'بريطانيا', 'country_en' => 'United Kingdom', 'capital_ar' => 'لندن', 'capital_en' => 'London', 'phone' => '0044'],
    ['country_ar' => 'بنين', 'country_en' => 'Benin', 'capital_ar' => 'بورتو نوفو', 'capital_en' => 'Porto-Novo', 'phone' => '00229'],
    ['country_ar' => 'تركمانستان', 'country_en' => 'Turkmenistan', 'capital_ar' => 'عشق آباد', 'capital_en' => 'Ashgabat', 'phone' => '00993'],
    ['country_ar' => 'تركيا', 'country_en' => 'Turkey', 'capital_ar' => 'أنقرة', 'capital_en' => 'Ankara', 'phone' => '0090'],
    ['country_ar' => 'تشاد', 'country_en' => 'Chad', 'capital_ar' => 'انجمينا', 'capital_en' => 'N\'Djamena', 'phone' => '00235'],
    ['country_ar' => 'تنزانيا', 'country_en' => 'Tanzania', 'capital_ar' => 'دار السلام', 'capital_en' => 'Dar es Salaam', 'phone' => '00255'],
    ['country_ar' => 'تونس', 'country_en' => 'Tunisia', 'capital_ar' => 'تونس', 'capital_en' => 'Tunis', 'phone' => '00216'],
    ['country_ar' => 'الجزائر', 'country_en' => 'Algeria', 'capital_ar' => 'الجزائر', 'capital_en' => 'Algiers', 'phone' => '00213'],
    ['country_ar' => 'السعودية', 'country_en' => 'Saudi Arabia', 'capital_ar' => 'الرياض', 'capital_en' => 'Riyadh', 'phone' => '00966'],
    ['country_ar' => 'السنغال', 'country_en' => 'Senegal', 'capital_ar' => 'دكار', 'capital_en' => 'Dakar', 'phone' => '00221'],
    ['country_ar' => 'الصين', 'country_en' => 'China', 'capital_ar' => 'بكين', 'capital_en' => 'Beijing', 'phone' => '0086'],
    ['country_ar' => 'العراق', 'country_en' => 'Iraq', 'capital_ar' => 'بغداد', 'capital_en' => 'Baghdad', 'phone' => '00964'],
    ['country_ar' => 'الفلبين', 'country_en' => 'Philippines', 'capital_ar' => 'مانيلا', 'capital_en' => 'Manila', 'phone' => '0063'],
    ['country_ar' => 'الكاميرون', 'country_en' => 'Cameroon', 'capital_ar' => 'ياوندي', 'capital_en' => 'Yaoundé', 'phone' => '00237'],
    ['country_ar' => 'الكونغو', 'country_en' => 'Congo', 'capital_ar' => 'كنشاسا', 'capital_en' => 'Kinshasa', 'phone' => '00243'],
    ['country_ar' => 'الكويت', 'country_en' => 'Kuwait', 'capital_ar' => 'الكويت', 'capital_en' => 'Kuwait City', 'phone' => '00965'],
    ['country_ar' => 'المغرب', 'country_en' => 'Morocco', 'capital_ar' => 'الرباط', 'capital_en' => 'Rabat', 'phone' => '00212'],
    ['country_ar' => 'الهند', 'country_en' => 'India', 'capital_ar' => 'نيودلهي', 'capital_en' => 'New Delhi', 'phone' => '0091'],
    ['country_ar' => 'اليمن', 'country_en' => 'Yemen', 'capital_ar' => 'صنعاء', 'capital_en' => 'Sana\'a', 'phone' => '00967'],
    ['country_ar' => 'اليونان', 'country_en' => 'Greece', 'capital_ar' => 'أثينا', 'capital_en' => 'Athens', 'phone' => '0030'],
    ['country_ar' => 'ألمانيا', 'country_en' => 'Germany', 'capital_ar' => 'برلين', 'capital_en' => 'Berlin', 'phone' => '0049'],
    ['country_ar' => 'أنغولا', 'country_en' => 'Angola', 'capital_ar' => 'لواندا', 'capital_en' => 'Luanda', 'phone' => '00244'],
    ['country_ar' => 'أوكرانيا', 'country_en' => 'Ukraine', 'capital_ar' => 'كييف', 'capital_en' => 'Kyiv', 'phone' => '00380'],
    ['country_ar' => 'إثيوبيا', 'country_en' => 'Ethiopia', 'capital_ar' => 'أديس أبابا', 'capital_en' => 'Addis Ababa', 'phone' => '00251'],
    ['country_ar' => 'إريتريا', 'country_en' => 'Eritrea', 'capital_ar' => 'أسمرة', 'capital_en' => 'Asmara', 'phone' => '00291'],
    ['country_ar' => 'إسبانيا', 'country_en' => 'Spain', 'capital_ar' => 'مدريد', 'capital_en' => 'Madrid', 'phone' => '0034'],
];

foreach ($entries as $entry) {
    Content::create([
        'subsection_id' => 7,
        'country' => [
            'en' => $entry['country_en'],
            'ar' => $entry['country_ar'],
        ],
        'capital' => [
            'en' => $entry['capital_en'],
            'ar' => $entry['capital_ar'],
        ],
        'type_number' => 'CountryCodes',
        'phone_number' => $entry['phone'],
    ]);
}

    //ServiceNumbers

    $entries = [
        ['paragraph_title_ar' => 'استعلام عن صدور فاتورة الهاتف', 'paragraph_title_en' => 'Phone bill inquiry', 'phone' => '121'],
        ['paragraph_title_ar' => 'استعلامات دولية', 'paragraph_title_en' => 'International inquiries', 'phone' => '149'],
        ['paragraph_title_ar' => 'استعلامات محافظات', 'paragraph_title_en' => 'Governorate inquiries', 'phone' => '148'],
        ['paragraph_title_ar' => 'الاستعلام ضمن مدينة دمشق', 'paragraph_title_en' => 'Inquiries within Damascus', 'phone' => '147'],
        ['paragraph_title_ar' => 'الاستعلام عن قيمة الفاتورة', 'paragraph_title_en' => 'Bill amount inquiry', 'phone' => '160'],
        ['paragraph_title_ar' => 'الاستفسار عن الأمور التقنية', 'paragraph_title_en' => 'Technical inquiries', 'phone' => '199'],
        ['paragraph_title_ar' => 'الإسعاف العسكري', 'paragraph_title_en' => 'Military ambulance', 'phone' => '118'],
        ['paragraph_title_ar' => 'الشرطة', 'paragraph_title_en' => 'Police', 'phone' => '113'],
        ['paragraph_title_ar' => 'الرقابات الهاتفية', 'paragraph_title_en' => 'Phone monitoring', 'phone' => '146'],
        ['paragraph_title_ar' => 'الساعة الناطقة', 'paragraph_title_en' => 'Talking clock', 'phone' => '151'],
        ['paragraph_title_ar' => 'السورية للتأمين', 'paragraph_title_en' => 'Syrian Insurance', 'phone' => '186'],
        ['paragraph_title_ar' => 'المجيب الآلي للمطار', 'paragraph_title_en' => 'Airport auto-responder', 'phone' => '9923'],
        ['paragraph_title_ar' => 'المرور', 'paragraph_title_en' => 'Traffic', 'phone' => '115'],
        ['paragraph_title_ar' => 'المكالمات الدولية', 'paragraph_title_en' => 'International calls', 'phone' => '143'],
        ['paragraph_title_ar' => 'المكالمات القطرية', 'paragraph_title_en' => 'National calls', 'phone' => '141'],
        ['paragraph_title_ar' => 'النجدة', 'paragraph_title_en' => 'Rescue', 'phone' => '112'],
        ['paragraph_title_ar' => 'شكاوى التعاون', 'paragraph_title_en' => 'Cooperation complaints', 'phone' => '119'],
        ['paragraph_title_ar' => 'شكاوى النقل الداخلي بدمشق', 'paragraph_title_en' => 'Damascus internal transport complaints', 'phone' => '165'],
        ['paragraph_title_ar' => 'شكاوى الهاتف', 'paragraph_title_en' => 'Phone complaints', 'phone' => '100'],
    ];

    foreach ($entries as $entry) {
        Content::create([
            'subsection_id' => 7,
            'paragraph_title' => [
                'en' => $entry['paragraph_title_en'],
                'ar' => $entry['paragraph_title_ar'],
            ],
            'type_number' => 'ServiceNumbers',
            'phone_number' => $entry['phone'],
        ]);
    }

    //PressReleases
    $entries= [
        ['paragraph_title_ar' => 'المؤتمر السنوي للشركة', 'paragraph_title_en' => '', 'date' => '2024-01-02','description_ar' => 'افتتح وزير الاتصالات والتقانة المهندس إياد الخطيب المؤتمر السنوي للشركة السورية للاتصالات لتقييم وتقويم أعمال الشركة خلال العام الماضي، ورسم خططها المستقبلية للعام الحالي، وذلك بحضور رئيس مجلس الإدارة الدكتور رغيد قصوعة والسيد المدير العام للشركة السورية للاتصالات المهندس سيف الدين الحسن ومدراء فروع الاتصالات في المحافظات. وخلال كلمته الافتتاحية أكد السيد الوزير على ضرورة الحفاظ على موارد الشركة المادية والبشرية وزيادة الإيرادات من خلال المحافظة على جودة الخدمات وتحسينها وإعادة المراكز المدمرة إلى الخدمة. فيما أكد السيد المدير العام للشركة السورية للاتصالات خلال المؤتمر أنه تم وضع استراتيجية الشركة للأعوام القادمة من خلال وثيقة تعتمد على الرؤية والرسالة والقيم الخاصة بالسورية للاتصالات وتحديد نقاط القوة والضعف. ووضع الأهداف الاستراتيجية الرئيسية وقائمة المشاريع المرتبطة بهذه الأهداف ليصار إلى تنفيذها خلال المرحلة القادمة، وتم الاستماع إلى مداخلات السادة مدراء الإدارات والفروع لإلقاء الضوء على الصعوبات التي تعترض الشركة في تنفيذ خططها والاقتراحات والحلول لتفادي المعوقات في ال 2023', 'description_en' => 'The Minister of Telecommunications and Technology, Eng. Iyad Al-Khatib, inaugurated the annual conference of the Syrian Telecom Company to evaluate and assess the companys work during the past year and outline its future plans for the current year. The conference was attended by the Chairman of the Board of Directors, Dr. Ragheed Qassoua, the General Manager of the Syrian Telecom Company, Eng. Saif Al-Din Al-Hassan, and the directors of the telecommunications branches in the governorates. During his opening speech, the Minister stressed the need to preserve the companys material and human resources and increase revenues by maintaining and improving the quality of services and restoring destroyed centers to service. The General Manager of the Syrian Telecom Company confirmed during the conference that the companys strategy for the coming years has been developed through a document based on the vision, mission, and values of the Syrian Telecom Company, identifying strengths and weaknesses. The main strategic objectives and a list of projects linked to these objectives were set to be implemented during the next phase. Interventions from the directors of departments and branches were heard to shed light on the difficulties facing the company in implementing its plans and to offer suggestions and solutions to avoid obstacles in 2023.'],
        ['paragraph_title_ar' => 'السورية للاتصالات تشارك بمعرض HiTech -2023', 'paragraph_title_en' => 'Syrian Telecom participates in HiTech 2023', 'date' => '2023-06-05','description_ar' => 'تتشرف الشركة السورية للاتصالات بدعوتكم لزيارة جناحها في معرض تكنولوجيا المعلومات والاتصالات بدورته التاسعة المقام على أرض مدينة المعارض في دمشق، وذلك من ٧ حتى ١١ حزيران. كونوا كتار وزوروا جناحنا لتشاركوا بالسحوبات الخاصة بزوار جناح السورية للاتصالات حصراً.. أوقات الزيارة: من الساعة 5 عصرا ولغاية الساعة 11 مساءً خدمة النقل مجانية للزوار على مدار الساعة طيلة أيام المعرض من جسر الرئيس وباب توما.', 'description_en' => 'Syrian Telecommunications Company is honored to invite you to visit its pavilion at the 9th Information and Communications Technology Exhibition, held at the Damascus Fairgrounds, from June 7th to 11th. Come in large numbers and visit our pavilion to participate in the raffles exclusively for visitors to the Syrian Telecom pavilion. Visiting hours: from 5 pm to 11 pm. Free transportation service for visitors 24 hours a day throughout the exhibition from the Presidents Bridge and Bab Touma.'],
        ['paragraph_title_ar' => 'أضرار الزلزال في قطاع الاتصالات', 'paragraph_title_en' => 'Earthquake damage to the telecommunications sector', 'date' => '2023-02-20','description_ar' => 'قال وزير الاتصالات والتقانة المهندس إياد الخطيب أن الوزارة عملت وبالسرعة القصوى منذ الساعات الأولى للزلزال الذي ضرب عدد من المحافظات السورية، على تقدي الأضرار واستعادة الاتصالات و تأمين مستلزمات التواصل سواء بالاتصال الأرضي أوالانترنت عبر مراكز السورية للاتصالات أو من خلال الاتصالات الخليوية، مؤكداٌ أن الوزارة بكوادرها وفرقها باشرت العمل ميدانياً منذ اليوم الأول للزلزال من خلال تشكيل فرق عمل ميدانية لإصلاح شبكات الهاتف، إلى جانب الاستمرار في العمل ضمن المراكز الهاتفية لتأمين الاتصالات وضمان بقائها في حالة الجاهزية القصوى نظرا لأهميتها وأهمية التواصل في عمليات الإنقاذ.', 'description_en' => 'The Minister of Communications and Technology, Eng. Iyad Al-Khatib, said that the ministry has been working at maximum speed since the first hours of the earthquake that struck a number of Syrian governorates, to assess the damage, restore communications, and secure communication requirements, whether through landlines or the Internet via Syrian Telecom centers or through cellular communications. He stressed that the ministry, with its cadres and teams, began field work since the first day of the earthquake by forming field work teams to repair telephone networks, in addition to continuing to work within telephone centers to secure communications and ensure they remain in a state of maximum readiness due to their importance and the importance of communication in rescue operations.'],
    ]; 
     foreach ($entries as $entry) {
        Content::create([
            'subsection_id' => 8,
            'paragraph_title' => [
                'en' => $entry['paragraph_title_en'],
                'ar' => $entry['paragraph_title_ar'],
            ],
            'date' => $entry['date'],
            'description' => [
                'en' => $entry['description_en'],
                'ar' => $entry['description_ar'],
            ],
            
        ]);
     }

     //Section {Fixed Phone Services}
     $entries= [
        ['paragraph_title_ar' => 'تركيب الهاتف الثابت', 'paragraph_title_en' => 'Landline telephone installation', 'description_ar' => "أجر تركيب الهاتف الثابت : / 22,500 / ل.س . \nيتم تقديم طلب الاشتراك في المركز الهاتفي (مركز خدمات الزبائن ) من قبل صاحب العلاقة أو وكيله القانوني و في حال توفر الإمكانية الفنية يتم التوقيع على العقد .\nأجر الاشتراك الشهري: / 3,100 / ل.س  مع : \n/ 150 / مكالمة محلية مجانية شهريا علماً أن كل مكالمة / 3 / دقائق.\n/ 75 / دقيقة قطرية مجانية شهريا.\nوفي حال عدم توفر الامكانية الفنية لتركيب هاتف عن طريق الشبكة الأرضية يمكن الحصول على خدمة الهاتف عبر محطات 4RF أو WCDMA (متوفرة في بعض المراكز) وبنفس أجور الهاتف الثابت .", 'description_en' => "Landline installation fee: 22,500 SYP.\nThe subscription application must be submitted to the call center (customer service center) by the interested party or their legal representative. If technically feasible, the contract must be signed.\nMonthly subscription fee: 3,100 SYP with:\n150 free local calls per month, with each call being 3 minutes.\n75 free Qatari minutes per month.\nIf the technical capability to install a landline phone is not available, telephone service can be obtained via 4RF or WCDMA stations (available in some centers) at the same cost as a landline."],
        ['paragraph_title_ar' => 'تركيب الهاتف الثابت لغير السوريين', 'paragraph_title_en' => 'Landline telephone installation for non-Syrians', 'description_ar' => "أجر تركيب الهاتف الثابت : / 22,500 / ل.س.  \nيتم  تقديم طلب الاشتراك في المركز الهاتفي (مركز خدمات الزبائن ) من قبل صاحب  العلاقة أو وكيله القانوني و في حال توفر الإمكانية يتم التوقيع على العقد.\n- أجر الاشتراك الشهري : / 3,100 / ل.س مع:\n/ 150 / مكالمة محلية مجانية شهريا علماً أن كل مكالمة / 3 / دقائق.\n/ 75 / دقيقة قطرية مجانية شهريا.\n- رسم تأمين لدى تركيب هاتف ثابت محجوب عن النداء الدولي فقط أو عن كافة النداءات / 45,000 / ل.س.\n- رسم التأمين لدى تركيب هاتف ثابت / 450,000 / ل.س في حال الإبقاء على النداءات الهاتفية كافة مفتوحة أو فتح النداء الدولي فقط.\n- وجود خيار قبول كفيل كشرط الإعفاء من رسم التأمين في كلا الحالتين المذكورتين.",'description_en'=>"Fixed phone installation fee: / 22,500 / SYP. The subscription application is submitted to the call center (customer service center) by the interested party or his legal representative, and if possible, the contract is signed.\n- Monthly subscription fee: / 3,100 / SYP with:\n/ 150 free local calls per month, noting that each call is / 3 / minutes.\n/ 75 free Qatari minutes per month.\n- Insurance fee when installing a fixed phone blocked from international calls only or from all calls / 45,000 / SYP.\n- Insurance fee when installing a fixed phone / 450,000 / SYP in the event that all phone calls are kept open or international calls are opened only.\n- There is an option to accept a guarantor as a condition for exemption from the insurance fee in both cases mentioned."],
        ['paragraph_title_ar' => 'نقل الاشتراك الهاتفي', 'paragraph_title_en' => 'Transferring your telephone subscription', 'description_ar' => "نقل الاشتراك الهاتفي ضمن المركز الواحد:\nنقل الخط الهاتفي إلى عنوان آخر يعود لنفس المشترك مع كافة الميزات المرتبطة بالخط الهاتفي ومن ضمنها بوابة ADSL ولا يترتب على المشترك أجور نقل البوابة ضمن المركز الواحد.\nأجور نقل الهاتف الثابت: / 11,500 / ل.س لمرة واحدة.\nيعتبر نقل الاشتراك الهاتفي خارج المركز هو عملية إلغاء وتركيب جديد .\nوثائق الخدمة:\nطلب خدمة من الشركة  السورية للاتصالات : يتم تقديم طلب النقل ( المعتمد من السورية للاتصالات )  من قبل صاحب العلاقة أو وكيله القانوني مع إلصاق الطابع المالي على الطلب أصولاً إلى مركز الاتصالات.\nصورة عن الهوية الشخصية للسوريين ومن في حكمهم أو صورة عن جواز السفر لغير  السوريين وتمهر بختم السورية للاتصالات .\nالمتطلبات:\nتوفر الإمكانية الفنية لدى الجهة المنقول إليها ليتم تركيبه .",'description_en'=>"Telephone Subscription Transfer Within the One Stop Shop:\nTransferring the telephone line to another address belonging to the same subscriber with all the features associated with the telephone line, including the ADSL gateway. The subscriber is not liable for the gateway transfer fees within the one stop shop.\nFixed line transfer fees: / 11,500 / SYP for one time.\nTransferring the telephone subscription outside the center is considered a cancellation and new installation process.\nService Documents:\nService Request from the Syrian Telecom Company: The transfer request (approved by the Syrian Telecom Company) is submitted by the interested party or his legal representative, with the financial stamp duly affixed to the request to the call center.\nA copy of the personal ID for Syrians and those in a similar position, or a copy of the passport for non-Syrians, stamped with the Syrian Telecom seal.\nRequirements:\nThe entity to which the transfer is made must have the technical capability to install it."],
    ]; 
     foreach ($entries as $entry) {
        Content::create([
            'section_id' => 4,
            'paragraph_title' => [
                'en' => $entry['paragraph_title_en'],
                'ar' => $entry['paragraph_title_ar'],
            ],
            'description' => [
                'en' => $entry['description_en'],
                'ar' => $entry['description_ar'],
            ],
            
        ]);
     }

     //Section {Fixed Phone MinuteFees}
     $entries= [
        ['paragraph_title_ar' => 'أجر المكالمة المحلية', 'paragraph_title_en' => '', 'description_ar' => "أجر المكالمة المحلية على الهاتف الثابت لكل ثلاث دقائق بـ / 3.5 / ل.س.\nيمنح كل اشتراك هاتفي شهرياً / 150 / مكالمة محلية مجانية",'description_en'=>"The cost of a local call to a landline is 3.5 SYP per three minutes.\nEach monthly telephone subscription provides 150 free local calls."],
        ['paragraph_title_ar' => 'أجرة الدقيقة القطرية', 'paragraph_title_en' => '', 'description_ar' => "من الساعة /9.00/ صباحاً حتى الساعة/5.00/ مساءاً / 11 / ل.س.\nمن الساعة /5.00/مساءاً حتى الساعة /9.00/ صباحاً / 5.5 / ل.س.\nيوم الجمعة كاملاً / 5.5 / ل.س.\nيمنح كل اشتراك هاتفي / 75 / دقيقة قطرية مجانية شهرياً.", 'description_en' => "From 9:00 AM to 5:00 PM / 11 SYP\nFrom 5:00 PM to 9:00 AM / 5.5 SYP\nFriday all day / 5.5 SYP\nEach phone subscription is granted 75 free Qatari minutes per month."],
        ['paragraph_title_ar' => 'أجر الدقيقة من هاتف ثابت لخلوي', 'paragraph_title_en' => '', 'description_ar' => "في الوقت العادي (من الساعة 9:00 صباحاً حنى 1:00 ليلاً) / 52 / ل.س.\nفي وقت التخفيض (من الساعة 1:00ليلاً حتى 9:00 صباحاً) / 48 / ل.س.",'description_en' => "During regular hours (from 9:00 AM to 1:00 AM) / 52 SYP\nDuring discount hours (from 1:00 AM to 9:00 AM) / 48 SYP"],
    ]; 
     foreach ($entries as $entry) {
        Content::create([
            'section_id' => 5,
            'paragraph_title' => [
                'en' => $entry['paragraph_title_en'],
                'ar' => $entry['paragraph_title_ar'],
            ],
            'description' => [
                'en' => $entry['description_en'],
                'ar' => $entry['description_ar'],
            ]
        ]);
        
     }
}
}

