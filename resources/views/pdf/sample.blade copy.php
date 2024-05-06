<!DOCTYPE html>
<html>
<head>
	<title>Marketing Resume</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">



  <link rel="stylesheet" href="cv/assets/css/bootstrap.min.css">
  {{-- <link rel="stylesheet" type="text/css" href="cv/assets/fonts/font-awesome/font-awesome.css"> --}}
  <link rel="stylesheet" type="text/css" href="cv/assets/css/animate.css">

  {{-- <link rel="stylesheet" type="text/css" href="cv/assets/slick.slider/slick-theme.css">
  <link rel="stylesheet" type="text/css" href="cv/assets/slick.slider/slick.css"> --}}
  {{-- <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Space+Mono:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"> --}}

  <link rel="stylesheet" type="text/css" href="cv/assets/fonts/custom-fonts.css">
	<link rel="stylesheet" type="text/css" href="cv/style.css">
	<link rel="stylesheet" type="text/css" href="cv/assets/css/responsive.css">


  <svg style="display: none;">

    <symbol id="personal-icon-svg" width="23" height="29" viewBox="0 0 23 29" xmlns="http://www.w3.org/2000/svg">
      <path d="M22.6588 27.2921C22.6326 27.2072 22.0073 25.1856 21.0777 22.8644C19.8392 19.7694 16.2589 17.9224 11.4998 17.9224C6.74077 17.9224 3.15957 19.7694 1.92197 22.8644C0.993306 25.1856 0.36704 27.2062 0.34184 27.2921C0.189706 27.784 0.465973 28.3066 0.958773 28.4588C1.05024 28.4868 1.14264 28.4998 1.23317 28.4998C1.63171 28.4998 2.00131 28.2422 2.12451 27.8418C2.13104 27.8213 2.75544 25.8044 3.65424 23.5578C4.59877 21.1974 7.53131 19.7881 11.4998 19.7881C15.4674 19.7881 18.4 21.1974 19.3445 23.5578C20.2452 25.8044 20.8686 27.8204 20.8742 27.8409C21.0264 28.3328 21.5481 28.61 22.0409 28.4578C22.5337 28.3066 22.81 27.784 22.6588 27.2921Z"/>
      <path d="M11.4999 14.8108C15.446 14.8108 18.6557 11.6011 18.6557 7.65587C18.6557 3.70973 15.446 0.5 11.4999 0.5C7.55373 0.5 4.34399 3.70973 4.34399 7.65587C4.34399 11.6011 7.55373 14.8108 11.4999 14.8108ZM11.4999 2.36667C14.4165 2.36667 16.7891 4.7392 16.7891 7.65587C16.7891 10.5716 14.4165 12.9441 11.4999 12.9441C8.58319 12.9441 6.21066 10.5716 6.21066 7.65587C6.21066 4.7392 8.58319 2.36667 11.4999 2.36667Z"/>
    </symbol>

    <symbol id="education-icon" width="29" height="21" viewBox="0 0 29 21" xmlns="http://www.w3.org/2000/svg">
        <path d="M25.8412 16.6608V7.91735H25.8328L28.5 6.68255L14.5 0.201172L0.5 6.68255L6.21791 9.32979V14.0148C6.21791 16.275 9.85604 18.0456 14.5 18.0456C19.144 18.0456 22.7821 16.275 22.7821 14.0148V9.32979L24.7156 8.43442V16.6608C23.8259 16.9078 23.17 17.7233 23.17 18.6908C23.17 19.8534 24.1158 20.7989 25.2781 20.7989C26.4408 20.7989 27.3865 19.8531 27.3865 18.6908C27.3868 17.7233 26.731 16.9078 25.8412 16.6608ZM14.5 1.44126L25.821 6.68255L14.5 11.9238L3.17898 6.68255L14.5 1.44126ZM21.6568 14.0145C21.6568 15.3887 18.7174 16.9197 14.5 16.9197C10.2823 16.9197 7.3432 15.3884 7.3432 14.0145V9.85059L14.5 13.1639L21.6568 9.85059V14.0145ZM25.2784 19.6733C24.7365 19.6733 24.2956 19.2325 24.2956 18.6905C24.2956 18.1486 24.7365 17.7074 25.2784 17.7074C25.8204 17.7074 26.2616 18.1482 26.2616 18.6905C26.2616 19.2325 25.8207 19.6733 25.2784 19.6733Z"/>
    </symbol>
    <symbol id="work-icon" width="29" height="29" viewBox="0 0 29 29" xmlns="http://www.w3.org/2000/svg">
        <path d="M14.4999 1.9C15.6138 1.9 16.6821 2.3425 17.4698 3.13015C18.2574 3.9178 18.6999 4.98609 18.6999 6.1H20.0999C20.0999 4.61479 19.5099 3.19041 18.4597 2.1402C17.4095 1.09 15.9851 0.5 14.4999 0.5C13.0147 0.5 11.5903 1.09 10.5401 2.1402C9.4899 3.19041 8.8999 4.61479 8.8999 6.1H10.2999C10.2999 4.98609 10.7424 3.9178 11.5301 3.13015C12.3177 2.3425 13.386 1.9 14.4999 1.9Z"/>
        <path d="M25.7 13.1002H3.3C2.9287 13.1002 2.5726 12.9527 2.31005 12.6901C2.0475 12.4276 1.9 12.0715 1.9 11.7002H0.5V25.7002C0.5 26.4428 0.794999 27.155 1.3201 27.6801C1.8452 28.2052 2.55739 28.5002 3.3 28.5002H25.7C26.4426 28.5002 27.1548 28.2052 27.6799 27.6801C28.205 27.155 28.5 26.4428 28.5 25.7002V11.7002H27.1C27.1 12.0715 26.9525 12.4276 26.69 12.6901C26.4274 12.9527 26.0713 13.1002 25.7 13.1002ZM27.1 25.7002C27.1 26.0715 26.9525 26.4276 26.69 26.6901C26.4274 26.9527 26.0713 27.1002 25.7 27.1002H3.3C2.9287 27.1002 2.5726 26.9527 2.31005 26.6901C2.0475 26.4276 1.9 26.0715 1.9 25.7002V14.1222C2.32538 14.3689 2.80824 14.4993 3.3 14.5002H25.7C26.1918 14.4993 26.6746 14.3689 27.1 14.1222V25.7002Z"/>
        <path d="M25.7 6.1001H3.3C2.55739 6.1001 1.8452 6.3951 1.3201 6.9202C0.794999 7.4453 0.5 8.15749 0.5 8.9001V10.3001H1.9V8.9001C1.9 8.52879 2.0475 8.1727 2.31005 7.91015C2.5726 7.6476 2.9287 7.5001 3.3 7.5001H25.7C26.0713 7.5001 26.4274 7.6476 26.69 7.91015C26.9525 8.1727 27.1 8.52879 27.1 8.9001V10.3001H28.5V8.9001C28.5 8.15749 28.205 7.4453 27.6799 6.9202C27.1548 6.3951 26.4426 6.1001 25.7 6.1001Z"/>
        <path d="M1.9 10.2998H0.5V11.6998H1.9V10.2998Z"/>
        <path d="M28.5001 10.2998H27.1001V11.6998H28.5001V10.2998Z"/>
        <path d="M13.0999 15.8998C12.7133 15.8998 12.3999 16.2132 12.3999 16.5998C12.3999 16.9864 12.7133 17.2998 13.0999 17.2998H15.8999C16.2865 17.2998 16.5999 16.9864 16.5999 16.5998C16.5999 16.2132 16.2865 15.8998 15.8999 15.8998H13.0999Z"/>
     </symbol>
     <symbol id="skill-icon" width="27" height="29" viewBox="0 0 27 29" xmlns="http://www.w3.org/2000/svg">
        <path d="M13.5001 4.5468C11.8172 4.54684 10.1717 5.04741 8.76995 5.98576C7.3682 6.92412 6.27258 8.25849 5.62044 9.8216C4.9683 11.3847 4.78866 13.107 5.10404 14.7725C5.41943 16.4381 6.2158 17.9728 7.39332 19.1842C7.88856 19.6738 8.17721 20.3371 8.19915 21.0358C8.20542 21.1818 8.23019 21.3265 8.27286 21.4662C8.06807 21.4756 7.87473 21.5641 7.73294 21.7133C7.59115 21.8624 7.51182 22.0609 7.51139 22.2674V23.5677C7.51171 23.7729 7.58994 23.9701 7.73002 24.119C7.8701 24.2679 8.06142 24.3572 8.26474 24.3686V25.4325C8.25204 25.6456 8.32327 25.8551 8.46297 26.0156C8.60268 26.1761 8.79957 26.2746 9.01092 26.2897H10.1235V26.486C10.1241 27.02 10.3349 27.5318 10.7097 27.9094C11.0844 28.2869 11.5925 28.4993 12.1224 28.5H14.9004C15.4303 28.4993 15.9383 28.2868 16.313 27.9093C16.6877 27.5318 16.8986 27.0199 16.8993 26.486V26.2897H18.0116C18.2229 26.2746 18.4198 26.1761 18.5595 26.0156C18.6992 25.8551 18.7704 25.6456 18.7577 25.4325V24.3686C18.9611 24.3572 19.1524 24.2679 19.2925 24.119C19.4325 23.9701 19.5108 23.7729 19.5111 23.5677V22.2674C19.5108 22.057 19.4285 21.855 19.282 21.705C19.1354 21.555 18.9363 21.4689 18.7274 21.4653C18.7696 21.3258 18.7941 21.1815 18.8005 21.0358C18.8225 20.3371 19.1111 19.6738 19.6064 19.1842C20.7838 17.9728 21.5802 16.4382 21.8956 14.7727C22.211 13.1072 22.0314 11.385 21.3794 9.82189C20.7273 8.25881 19.6318 6.92443 18.2301 5.98603C16.8285 5.04763 15.1831 4.54696 13.5001 4.5468ZM12.2595 14.5423H11.385C11.212 14.5423 11.0429 14.4906 10.8991 14.3938C10.7553 14.297 10.6432 14.1594 10.577 13.9984C10.5108 13.8374 10.4935 13.6602 10.5273 13.4893C10.561 13.3184 10.6443 13.1614 10.7666 13.0382C10.8889 12.915 11.0447 12.831 11.2144 12.797C11.384 12.763 11.5599 12.7805 11.7197 12.8472C11.8795 12.9139 12.0161 13.0268 12.1122 13.1717C12.2083 13.3166 12.2595 13.487 12.2595 13.6612V14.5423ZM13.8984 21.4653H13.1019V15.392H13.8984V21.4653ZM18.6697 22.3149V23.5224H8.35345V22.3131L18.6697 22.3149ZM16.0576 26.486C16.0573 26.7949 15.9355 27.0911 15.7189 27.3096C15.5023 27.5282 15.2085 27.6513 14.9019 27.6519H12.1227C11.8159 27.6516 11.5218 27.5287 11.3048 27.3101C11.0879 27.0915 10.9659 26.7952 10.9655 26.486V26.2897H16.0566L16.0576 26.486ZM17.916 25.441H9.10806V24.3711H17.9163L17.916 25.441ZM19.0054 18.5913C18.3662 19.2312 17.9925 20.092 17.96 20.9993C17.9527 21.1664 17.8985 21.3281 17.8039 21.4656H14.7408V15.3923H15.6153C15.9551 15.3923 16.2872 15.2908 16.5697 15.1006C16.8522 14.9104 17.0724 14.6401 17.2024 14.3239C17.3324 14.0076 17.3664 13.6596 17.3001 13.3239C17.2339 12.9881 17.0703 12.6798 16.83 12.4377C16.5898 12.1957 16.2837 12.0308 15.9504 11.964C15.6172 11.8973 15.2718 11.9315 14.9579 12.0625C14.644 12.1935 14.3757 12.4154 14.187 12.7C13.9982 12.9846 13.8974 13.3192 13.8974 13.6615V14.5426H13.101V13.6615C13.101 13.3192 13.0002 12.9846 12.8115 12.7C12.6227 12.4154 12.3544 12.1935 12.0405 12.0625C11.7266 11.9315 11.3812 11.8973 11.048 11.964C10.7148 12.0308 10.4087 12.1957 10.1684 12.4377C9.92817 12.6798 9.76456 12.9881 9.69827 13.3239C9.63199 13.6596 9.66601 14.0076 9.79603 14.3239C9.92605 14.6401 10.1462 14.9104 10.4287 15.1006C10.7112 15.2908 11.0434 15.3923 11.3831 15.3923H12.2577V21.4656H9.19645C9.10177 21.3281 9.04763 21.1664 9.04028 20.9993C9.00785 20.092 8.63411 19.2312 7.99488 18.5913C6.93331 17.4992 6.21534 16.1157 5.931 14.6142C5.64666 13.1127 5.80859 11.5601 6.3965 10.1509C6.9844 8.74178 7.97212 7.53883 9.23582 6.69292C10.4995 5.847 11.983 5.39575 13.5001 5.39575C15.0173 5.39575 16.5008 5.847 17.7645 6.69292C19.0282 7.53883 20.0159 8.74178 20.6038 10.1509C21.1917 11.5601 21.3536 13.1127 21.0693 14.6142C20.785 16.1157 20.067 17.4992 19.0054 18.5913ZM14.7408 14.5423V13.6612C14.7408 13.487 14.792 13.3166 14.8881 13.1717C14.9842 13.0268 15.1208 12.9139 15.2806 12.8472C15.4404 12.7805 15.6163 12.763 15.7859 12.797C15.9556 12.831 16.1114 12.915 16.2337 13.0382C16.356 13.1614 16.4393 13.3184 16.473 13.4893C16.5068 13.6602 16.4895 13.8374 16.4233 13.9984C16.3571 14.1594 16.245 14.297 16.1012 14.3938C15.9574 14.4906 15.7883 14.5423 15.6153 14.5423H14.7408ZM13.0791 2.71284V0.924819C13.0791 0.81215 13.1235 0.704096 13.2026 0.624427C13.2817 0.544758 13.3889 0.5 13.5008 0.5C13.6126 0.5 13.7199 0.544758 13.7989 0.624427C13.878 0.704096 13.9224 0.81215 13.9224 0.924819V2.71284C13.9224 2.82551 13.878 2.93356 13.7989 3.01323C13.7199 3.0929 13.6126 3.13766 13.5008 3.13766C13.3889 3.13766 13.2817 3.0929 13.2026 3.01323C13.1235 2.93356 13.0791 2.82551 13.0791 2.71284ZM6.9295 2.81228C6.90185 2.76399 6.88392 2.71069 6.87672 2.65542C6.86952 2.60015 6.8732 2.54399 6.88754 2.49015C6.90188 2.43631 6.92661 2.38584 6.96031 2.34163C6.99401 2.29742 7.03602 2.26033 7.08395 2.23248C7.18075 2.17623 7.29576 2.16102 7.40368 2.1902C7.45712 2.20465 7.50721 2.22956 7.55109 2.26352C7.59497 2.29747 7.63179 2.3398 7.65943 2.38809L8.54678 3.93663C8.57443 3.985 8.59235 4.03838 8.59952 4.09373C8.60669 4.14908 8.60296 4.20531 8.58856 4.2592C8.57416 4.3131 8.54937 4.36361 8.51559 4.40786C8.48181 4.4521 8.43972 4.48921 8.39171 4.51706C8.3437 4.54491 8.29071 4.56297 8.23578 4.57019C8.18084 4.57741 8.12504 4.57366 8.07154 4.55915C8.01804 4.54464 7.96791 4.51966 7.92399 4.48563C7.88008 4.4516 7.84325 4.40919 7.8156 4.36082L6.9295 2.81228ZM4.65287 8.28363C4.62521 8.33189 4.58839 8.37419 4.54451 8.4081C4.50062 8.44202 4.45054 8.46689 4.39711 8.48129C4.34368 8.4957 4.28796 8.49936 4.23313 8.49206C4.1783 8.48477 4.12543 8.46666 4.07754 8.43877L2.54053 7.54602C2.44382 7.48977 2.37325 7.39712 2.34434 7.28844C2.31543 7.17977 2.33056 7.06397 2.38639 6.96654C2.44222 6.8691 2.53419 6.798 2.64205 6.76887C2.74992 6.73975 2.86485 6.75499 2.96156 6.81124L4.49858 7.70336C4.54655 7.73123 4.5886 7.76835 4.62233 7.81261C4.65605 7.85686 4.68079 7.90738 4.69512 7.96127C4.70945 8.01517 4.71309 8.07138 4.70584 8.12669C4.69859 8.182 4.68059 8.23534 4.65287 8.28363ZM2.86286 13.8535H1.08816C0.97633 13.8535 0.86908 13.8087 0.790004 13.7291C0.710928 13.6494 0.666504 13.5413 0.666504 13.4287C0.666504 13.316 0.710928 13.2079 0.790004 13.1283C0.86908 13.0486 0.97633 13.0038 1.08816 13.0038H2.86286C2.97469 13.0038 3.08194 13.0486 3.16102 13.1283C3.24009 13.2079 3.28452 13.316 3.28452 13.4287C3.28452 13.5413 3.24009 13.6494 3.16102 13.7291C3.08194 13.8087 2.97469 13.8535 2.86286 13.8535ZM4.65287 18.5756C4.70866 18.6731 4.72375 18.7889 4.69482 18.8976C4.66588 19.0063 4.5953 19.099 4.49858 19.1552L2.96156 20.0492C2.86522 20.101 2.75269 20.113 2.64771 20.0828C2.54274 20.0525 2.45353 19.9824 2.3989 19.8872C2.34428 19.7919 2.32852 19.679 2.35494 19.5723C2.38136 19.4656 2.44791 19.3733 2.54053 19.3151L4.07754 18.4211C4.17427 18.3648 4.2892 18.3496 4.39708 18.3787C4.50495 18.4078 4.59696 18.4788 4.65287 18.5762V18.5756ZM24.6137 19.8938C24.5862 19.9421 24.5494 19.9844 24.5056 20.0184C24.4617 20.0524 24.4117 20.0773 24.3583 20.0917C24.3048 20.1062 24.2491 20.1099 24.1943 20.1026C24.1395 20.0953 24.0866 20.0772 24.0387 20.0492L22.5017 19.1559C22.4538 19.128 22.4119 19.0909 22.3782 19.0467C22.3445 19.0025 22.3198 18.9521 22.3055 18.8983C22.2912 18.8445 22.2876 18.7883 22.2948 18.7331C22.302 18.6779 22.3199 18.6246 22.3476 18.5764C22.3752 18.5281 22.412 18.4858 22.4559 18.4519C22.4998 18.418 22.5498 18.3931 22.6032 18.3787C22.6567 18.3643 22.7124 18.3606 22.7672 18.3679C22.822 18.3752 22.8749 18.3932 22.9228 18.4211L24.4598 19.3151C24.5077 19.3429 24.5496 19.38 24.5833 19.4242C24.6169 19.4684 24.6416 19.5188 24.6559 19.5726C24.6702 19.6264 24.6739 19.6825 24.6666 19.7377C24.6594 19.793 24.6414 19.8462 24.6137 19.8944V19.8938ZM26.3332 13.4306C26.3332 13.5431 26.2888 13.651 26.2099 13.7305C26.1309 13.8101 26.0238 13.8547 25.9121 13.8547H24.1374C24.0256 13.8547 23.9184 13.81 23.8393 13.7303C23.7602 13.6507 23.7158 13.5426 23.7158 13.4299C23.7158 13.3173 23.7602 13.2092 23.8393 13.1295C23.9184 13.0499 24.0256 13.0051 24.1374 13.0051H25.9121C25.9675 13.0051 26.0224 13.0161 26.0735 13.0375C26.1247 13.0589 26.1712 13.0903 26.2103 13.1298C26.2494 13.1693 26.2804 13.2162 26.3015 13.2678C26.3226 13.3195 26.3333 13.3747 26.3332 13.4306ZM22.3474 8.28363C22.3197 8.23534 22.3017 8.182 22.2945 8.12669C22.2872 8.07138 22.2908 8.01517 22.3052 7.96127C22.3195 7.90738 22.3442 7.85686 22.378 7.81261C22.4117 7.76835 22.4537 7.73123 22.5017 7.70336L24.0387 6.80935C24.1357 6.7531 24.2509 6.73796 24.3589 6.76726C24.4669 6.79656 24.559 6.86791 24.6148 6.96559C24.6707 7.06328 24.6857 7.17931 24.6566 7.28817C24.6275 7.39702 24.5567 7.48977 24.4598 7.54602L22.9228 8.44003C22.8749 8.46792 22.822 8.48603 22.7672 8.49332C22.7123 8.50062 22.6566 8.49696 22.6032 8.48255C22.5498 8.46815 22.4997 8.44327 22.4558 8.40936C22.4119 8.37544 22.3751 8.33315 22.3474 8.28489V8.28363ZM18.4541 3.93663L19.3409 2.38809C19.3967 2.29065 19.4887 2.21955 19.5965 2.19042C19.7044 2.1613 19.8193 2.17654 19.916 2.23279C20.0127 2.28904 20.0833 2.3817 20.1122 2.49037C20.1411 2.59905 20.126 2.71484 20.0702 2.81228L19.1847 4.36082C19.157 4.40907 19.1202 4.45136 19.0764 4.48527C19.0325 4.51919 18.9824 4.54406 18.929 4.55848C18.8756 4.5729 18.8199 4.57658 18.7651 4.56932C18.7103 4.56205 18.6574 4.54397 18.6095 4.51612C18.5616 4.48826 18.5197 4.45118 18.486 4.40699C18.4523 4.36279 18.4276 4.31235 18.4133 4.25854C18.399 4.20473 18.3954 4.1486 18.4026 4.09337C18.4098 4.03814 18.4277 3.98488 18.4554 3.93663H18.4541Z"/>
      </symbol>



</svg>


</head>
<body>


<header class="header">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="header-innr">
          <div class="logo">
            <a href="#">
              <img src="cv/assets/images/logo.png" alt="Logo" />
            </a>
          </div>
          <div class="header-rgt">
            <div class="nav-menu">
              <div id="toggleButton" style=""><i class="fa fa-bars" aria-hidden="true"></i></div>
              <ul id="menu" class="clearfix reset-list">
                <li><a class="active" href="#">HOME</a></li>
                <li><a href="#">SURVEY</a></li>
                <li><a href="#">NEWS</a></li>
                <li><a href="#">HOW TO EARN</a></li>
                <li><a href="#">ABOUT US</a></li>
                <li><a href="#">REWARD</a></li>
              </ul>
            </div>
            <div class="login">
              <a href="#">Login</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<style>
    table tr{
        min-width: 0px;
        max-width: 0px;
    }

    table td{
        min-width: 0px;
        max-width: 0px;
    }
</style>


<section class="resume-sec-wrp">
  <div class="container">
      <div class="row">
        <div class="col-sm-12">
          <div class="resume-main-block">
             <div class="resume-banner-wrp inline-bg" style="background:url(cv/assets/images/banner.png)">
                <h1>Resume</h1>
             </div><!-- End Off resume-banner-wrp -->
              <div class="block-750">
               <div class="resume-marketing-wrap">
                  <table class="table" style="min-width: 100px; max-width: 500px;">
                     <tbody>
                        <tr class="clearfix" style="padding-bottom: 0;">
                          <td class="clearfix marketing-lft" style="padding:0">
                             <table class="table profile-card" style="border-radius: 0;">
                                <tbody>
                                  <tr class="profile-info marketing-profile-info">
                                    <td>
                                      <img src="cv/assets/images/marketing-profile-img.png">
                                    </td>
                                    <td>
                                      <h4>Hani Husamuddin</h4>
                                      <h5>Frontend Developer</h5>
                                    </td>
                                  </tr>
                                  <tr class="marketing-info">
                                    <td>
                                      <p>Surakarta,  December 2, 1994</p>
                                      <p>+62 822 2045 4652</p>
                                      <p>hani.husam@gmail.com</p>
                                      <p>Yogyakarta, Indonesia</p>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info mk-personal-info">
                                      <h4>Personal</h4>
                                      <p>Father’s name</p>
                                      <h5>Salauddin Chowdhury</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>Mother’s name</p>
                                      <h5>Amena Begum</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>Nationality</p>
                                      <h5>Bangladeshi by Birth</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>National ID</p>
                                      <h5>0123 4567 7897</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info">
                                      <p>Religion</p>
                                      <h5>Islam</h5>
                                    </td>
                                  </tr>
                                  <tr>
                                    <td class="personal-info"><h4 style="margin-bottom: 0;">Skills</h4></td>
                                  </tr>
                                  <tr class="mk-skill-text">
                                    <td><i class="fa fa-circle" aria-hidden="true"></i> HTML and CSS</td>
                                    <td><i class="fa fa-circle" aria-hidden="true"></i> Scripting language: Javascript, Typescript, Python, Java</td>
                                    <td><i class="fa fa-circle" aria-hidden="true"></i> Framework/Library: Django, React, Next, Bootstrap, TailwindCSS, etc</td>
                                    <td><i class="fa fa-circle" aria-hidden="true"></i> Understanding UI Design; Visual Hierarchy, Design System, etc</td>
                                  </tr>
                                </tbody>
                             </table>
                          </td>
                          <td class="marketing-rgt">
                            <table class="table">
                              <tbody>
                                <tr class="mk-about-content">
                                  <td>
                                    <h4 class="mk-head-title">
                                        About
                                        <span></span>
                                    </h4>
                                    <p>I have a background in information technology, with a focus on frontend development and UI design. I am the type of person who seizes every opportunity to learn something new. That is why I enjoy challenges. From there, I'm under pressure to learn quickly and gain a lot of new experience.</p>
                                  </td>
                                </tr>
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        Education
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Stamford University</h5>
                                    <p>Bachelor of Fine Arts in Graphic Design | GPA: 3.4/4.0</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Stamford University</h5>
                                    <p>Bachelor of Fine Arts in Graphic Design | GPA: 3.4/4.0</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Stamford University</h5>
                                    <p>Bachelor of Fine Arts in Graphic Design | GPA: 3.4/4.0</p>
                                  </td>
                                </tr>
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        Experience
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Upwork</h5>
                                    <p>Frontend Developer | Nov 2019 - present</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Upwork</h5>
                                    <p>Frontend Developer | Nov 2019 - present</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Upwork</h5>
                                    <p>Frontend Developer | Nov 2019 - present</p>
                                  </td>
                                </tr>
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        Training
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Upwork</h5>
                                    <p>Frontend Developer | Nov 2019 - present</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Upwork</h5>
                                    <p>Frontend Developer | Nov 2019 - present</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>2018 – 2019</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Upwork</h5>
                                    <p>Frontend Developer | Nov 2019 - present</p>
                                  </td>
                                </tr>
                                <tr>
                                  <td style="border-top:0">
                                    <h4 class="mk-head-title">
                                        References
                                        <span></span>
                                    </h4>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>01</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Zakir Hossain</h5>
                                    <p>Senior Graphic Designer | Contact : 0123 456789</p>
                                  </td>
                                </tr>
                                <tr class="mk-education clearfix">
                                  <td style="border-top:0">
                                    <span>01</span>
                                  </td>
                                  <td style="border-top:0">
                                    <i class="fa fa-circle" aria-hidden="true"></i> 
                                    <h5>Zakir Hossain</h5>
                                    <p>Senior Graphic Designer | Contact : 0123 456789</p>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </td>
                        </tr>
                     </tbody>
                  </table>
               </div>
               <div class="cv-Continue-btn cv-preview-btn">
                   <button>Download</button>
                   <button>Edit</button>
                </div>
             </div><!--End Of block-680 -->
          </div><!-- End Of resume-main-block -->
        </div>
      </div>
  </div>    
</section><!-- end of .resume-content-wrp -->



<script src="https://code.jquery.com/jquery-3.0.0.js"></script>
<script src="https://code.jquery.com/jquery-migrate-3.0.0.js"></script>
<script src="cv/assets/js/bootstrap.min.js"></script>
<script src="cv/assets/js/ie10-viewport-bug-workaround.js"></script>

<script src="cv/assets/slick.slider/slick.js"></script>
<script src="cv/assets/js/wow.min.js"></script>
<script src="cv/assets/js/main.js"></script>

<script type="text/javascript">



</script>

</body>
</html>