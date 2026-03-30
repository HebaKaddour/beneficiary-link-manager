<div class="card mb-4 shadow-sm">
    <div class="card-header bg-dark text-white">
        المرفقات
    </div>

    <div class="card-body">

        @if($beneficiary->attachments->isEmpty())
            <div class="alert alert-warning text-center">
                لا يوجد مرفقات
            </div>
        @else

        @php

            $attachmentLabels = [
                'IdentityCard' => 'بطاقة الهوية / الإقامة',
                'FamilyCard' => 'كرت العائلة',
                'EmploymentCertificate' => 'تعريف بالراتب',
                'NationalAddress' => 'العنوان الوطني',
                'RentContract' => 'عقد الإيجار',
                'SocialSecurity' => 'مشهد الضمان',
                'PensionCertificate' => 'مشهد التقاعد',
                'DivorceDocs' => 'صك الطلاق',
                'WidowDocs' => 'صك الترمل / الوفاة',
                'AbandonmentDocs' => 'صك الهجر',
                'PrisonerFamilyDocs' => 'مشهد سجين',
                'DisabledFamilyDocs' => 'إثبات الإعاقة',
                'SiblingsDocs' => 'إثبات جمع الإخوة',
                'InsurancesCard' => 'بطاقة التأمينات',
                'SupportDeed' => 'إثبات الإعالة',
                'InheritanceDocs' => 'صك حصر الورثة',
                'NoIncome' => 'إثبات عدم وجود ضمان',
                'OwnershipDeed' => 'صك الملكية',

            ];


            $attachmentIcons = [
                'IdentityCard' => 'fa-id-card',
                'FamilyCard' => 'fa-users',
                'EmploymentCertificate' => 'fa-briefcase',
                'NationalAddress' => 'fa-map-marked-alt',
                'RentContract' => 'fa-file-contract',
                'SocialSecurity' => 'fa-hand-holding-heart',
                'PensionCertificate' => 'fa-user-clock',
                'DivorceDocs' => 'fa-file-signature',
                'WidowDocs' => 'fa-monument',
                'AbandonmentDocs' => 'fa-door-closed',
                'PrisonerFamilyDocs' => 'fa-gavel',
                'DisabledFamilyDocs' => 'fa-wheelchair',
                'SiblingsDocs' => 'fa-users',
                'InsurancesCard' => 'fa-id-card-alt',
                'SupportDeed' => 'fa-hands-helping',
                'InheritanceDocs' => 'fa-scroll',
                'NoIncome' => 'fa-file-alt',
                'OwnershipDeed' => 'fa-file-signature',
            ];
        @endphp

        <div class="row">
            @foreach($beneficiary->attachments as $file)

                @php
                   $url = asset($file->path);
                    $ext = strtolower(pathinfo($file->path, PATHINFO_EXTENSION));
                    $label = $attachmentLabels[$file->type] ?? $file->type;
                    $icon = $attachmentIcons[$file->type] ?? 'fa-file';
                @endphp

                <div class="col-md-3 mb-4">
                    <div class="card p-3 text-center shadow-sm h-100 d-flex flex-column justify-content-between">

                        <!-- الاسم مع الأيقونة -->
                        <div>
                            <i class="fas {{ $icon }} fa-2x mb-2 text-primary"></i>
                            <div><strong>{{ $label }}</strong></div>
                        </div>

                        <!-- الصورة أو أيقونة الملف -->
                        <div class="my-3">
                            @if(in_array($ext, ['jpg','jpeg','png','gif']))
                                <a href="{{ $url }}" target="_blank">
                                    <img src="{{ $url }}"
                                         class="img-fluid rounded"
                                         style="height:150px; object-fit:cover;">
                                </a>
                            @else
                                <a href="{{ $url }}" target="_blank">
                                    <i class="fa fa-file-pdf fa-4x text-danger"></i>
                                </a>
                            @endif
                        </div>

                        <!-- أزرار العرض والتحميل -->
                        <div>
                            <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-primary me-1">
                                عرض
                            </a>
                            <a href="{{ $url }}" download class="btn btn-sm btn-success">
                                تحميل
                            </a>
                        </div>

                    </div>
                </div>

            @endforeach
        </div>

        @endif

    </div>
</div>
