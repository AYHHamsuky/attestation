<?php

namespace Database\Seeders;

use App\Models\AttestationTemplate;
use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class AttestationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('email', 'admin@kadunaelectric.com')->first();
        $uploadedBy = $adminUser?->id ?? 1;

        $departmentHazards = $this->getDepartmentHazards();

        foreach ($departmentHazards as $deptSlug => $data) {
            $department = Department::where('slug', $deptSlug)->first();

            if (! $department) {
                continue;
            }

            AttestationTemplate::updateOrCreate(
                [
                    'department_id' => $department->id,
                    'year' => date('Y'),
                ],
                [
                    'hazards_risks' => $data['hazards'],
                    'attestation_statement' => $data['statement'],
                    'mandatory_note' => 'NOTE: Hard hats, and safety footwear are required in all Kaduna Electric field locations (Mandatory)',
                    'uploaded_by' => $uploadedBy,
                ]
            );
        }
    }

    private function getDepartmentHazards(): array
    {
        $baseStatement = 'I understand the hazards/risks associated with my Job and I will use the risks control which include the engineering and operational precautions indicated, including Personal Protective Equipment (PPE), for hazard containment and risk mitigation. This is for my own protection, and for the protection of other people, animals, and the environment. I agree to abide by the requirements noted above, and any additional requirements.';

        return [
            'engineering' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Electricity (Electrocution, induction, Electric flash)',
                        'source' => 'Contact with live wire (33, 11 & 0.415) kV',
                        'risk_level' => 'High',
                        'control' => "Proper outage management\nTeasing of the line\nTemporary grounding\nSafe distance from overhead wires (min. 1.0m for 33kV, 0.6m for 11kV)\nCaution signs\nPPE (insulated tools)\nApproved company procedures",
                    ],
                    [
                        'nature' => 'Height Difference (Fall from height, Slip, trip, Object Falling from height)',
                        'source' => 'Pole collapsing, Over-stretching of ladder, Trenches/excavation, Equipment lifting',
                        'risk_level' => 'High',
                        'control' => "Physical inspection of poles\nAvoid defective ladders\nUse tool rag\nFall arrest equipment\nHarness with shock-absorbing lanyard\nSafety belt, helmet, safety boots",
                    ],
                    [
                        'nature' => 'Overhead Object Loss/Dropping',
                        'source' => 'Rigging failure, Excessive load, Crane failure, Sling wire failure',
                        'risk_level' => 'High',
                        'control' => "Do not exceed crane capacity\nBalance loads within center of mass\nCompetent operators only\nInspect crane system regularly\nKeep away from crane radius\nUse tag lines on all lifts",
                    ],
                    [
                        'nature' => 'Biological (Poisoning, biting)',
                        'source' => 'Reptiles, Rodents, Insects attack',
                        'risk_level' => 'Medium',
                        'control' => "Health education\nPest control/fumigation\nAppropriate PPE\nHealth surveillance",
                    ],
                    [
                        'nature' => 'Hazardous Substances',
                        'source' => 'PCB-contained transformer oil, Petroleum solvents, Chemical substances',
                        'risk_level' => 'High',
                        'control' => "Safety boots, coverall, gloves\nFace mask/respirator\nProper outage management\nApplication on cold surfaces only",
                    ],
                    [
                        'nature' => 'Weather Condition (Lightning)',
                        'source' => 'Lightning, Heavy wind, Rainfall, Extreme temperature',
                        'risk_level' => 'Low',
                        'control' => "Suspend work in adverse weather\nNo work during lightning\nAdequate earthing\nToolbox meetings",
                    ],
                    [
                        'nature' => 'Violent Crime (Assault, Violence against individual)',
                        'source' => 'Aggrieved customers, Social disorder, Violent protests',
                        'risk_level' => 'Medium',
                        'control' => "Professional customer dealings\nEmergency response procedures\nNegotiation & counseling skills\nStandby security personnel\nPost-incident dialogue",
                    ],
                    [
                        'nature' => 'Job Demand (Excessive work load)',
                        'source' => 'Poor job planning, Inadequate manpower, Frequent deadlines',
                        'risk_level' => 'Medium',
                        'control' => "Adequate job planning\nUtilize annual leave\nTraining programs\nGood roster design\nWork-life balance initiatives",
                    ],
                ],
            ],

            'commercial' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Violent Crime (Assault, Violence against individual)',
                        'source' => 'Contact with aggrieved and unsatisfied customers, Breakdown of social order, lawlessness, riot, absence of government authority, Pressure Groups, violent or threatening protests against Company, people or asset',
                        'risk_level' => 'Medium',
                        'control' => "Ensure professionality while dealing with customers\nFollow Emergency Response Procedures\nUse negotiation skills and Counseling tactics\nEnsure Standby security personnel\nPost event dialogue",
                    ],
                    [
                        'nature' => 'Weather Condition (Lightning)',
                        'source' => 'Storm, extreme temperature',
                        'risk_level' => 'Low',
                        'control' => "Suspension - no work in adverse weather/lightning\nAdequate earthing\nToolbox meeting",
                    ],
                    [
                        'nature' => 'Job Demand (Excessive work load)',
                        'source' => 'Poor job planning and inadequacy of Manpower, frequent deadlines, and poor work-life balance',
                        'risk_level' => 'Medium',
                        'control' => "Adequate planning of the job\nUtilization of annual leave\nTraining and development programs\nGood designed shift patterns or rosters",
                    ],
                    [
                        'nature' => 'Road Traffic (Vehicle accident)',
                        'source' => 'Traveling in Vehicle for work purposes',
                        'risk_level' => 'Medium',
                        'control' => "Ensure vehicles are regularly maintained\nAvoid over-speeding\nAdhere to traffic regulations",
                    ],
                ],
            ],

            'rpu' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Electricity (Electrocution, induction, Electric flash)',
                        'source' => 'Contact with live wire (33, 11 & 0.415) kV',
                        'risk_level' => 'High',
                        'control' => "Ensure Proper outage management\nTeasing of the line\nApplication of Temporary grounding\nWorking at safe distance from overhead wires (minimum distance of 1.0 meter for 33kV & 0.6 meter for 11kV)\nUse of caution signs\nUse of PPE and insulated tools\nUse of approved company procedure",
                    ],
                    [
                        'nature' => 'Height Difference (Fall from height, Slip, trip, Object Falling from height)',
                        'source' => 'Structure failure i.e pole collapsing, over stretching of Ladder, trenches/open excavation, working tools, equipment/conductor lifted',
                        'risk_level' => 'High',
                        'control' => "Ensure Physical inspection of the structure/Pole\nAvoid using Ladders with defects\nUse of tool rag\nFall arrest equipment / personnel guard / harness\nHeavy or awkward load Climbing aids\nSlippery / uneven surface Harness\nShock absorbing lanyard and hooks Stanchions\nPPE (i.e. Safety belt and helmet, safety boot)",
                    ],
                    [
                        'nature' => 'Biological (Poisoning, biting)',
                        'source' => "Reptiles, Rodents and insect's attack. Bacteria & virus, Contaminated surfaces, food, water and body fluids",
                        'risk_level' => 'Medium',
                        'control' => "Health education\nPest control / fumigation\nUse Appropriate PPE\nHealth surveillance",
                    ],
                    [
                        'nature' => 'Violent Crime (Assault, Violence against individual)',
                        'source' => 'Contact with aggrieved and unsatisfied customers, Breakdown of social order, lawlessness, riot, absence of government authority, Pressure Groups, violent or threatening protests against Company, people or asset',
                        'risk_level' => 'Medium',
                        'control' => "Ensure professionality while dealing with customers\nFollow Emergency Response Procedures\nUse negotiation skills and Counseling tactics\nEnsure Standby security personnel\nPost event dialogue",
                    ],
                    [
                        'nature' => 'Weather Condition (Lightning)',
                        'source' => 'Storm, extreme temperature',
                        'risk_level' => 'Low',
                        'control' => "Suspension - no work in adverse weather / lighting\nAdequate earthing\nToolbox meeting",
                    ],
                    [
                        'nature' => 'Job Demand (Excessive work load)',
                        'source' => 'Poor job planning and inadequacy of Manpower, frequent deadlines, and poor work-life balance',
                        'risk_level' => 'Medium',
                        'control' => "Adequate planning of the job\nUtilization of annual leave\nTraining and development programs\nGood designed shift patterns or rosters",
                    ],
                ],
            ],

            'admin' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Ergonomic Injuries (Back pain, Eye strain)',
                        'source' => 'Prolonged sitting, poor posture, incorrect workstation setup',
                        'risk_level' => 'Medium',
                        'control' => "Use of ergonomic chairs and adjustable desks\nRegular breaks & stretching exercises\nHealth awareness training\nWork method training (manual lifting techniques, hoisting and lifting)",
                    ],
                    [
                        'nature' => 'Slips, Trips, and Falls (Wet floors, Loose cables, cluttered walkways)',
                        'source' => 'Spilled liquids, improperly stored materials, uneven surfaces',
                        'risk_level' => 'Medium',
                        'control' => "Keeping floors dry and clean\nMaintain clear, clutter-free walkways\nHold on to the railings while climbing/descending stairs\nProper storage of materials and cables\nRegular inspection of work areas",
                    ],
                    [
                        'nature' => 'Violent Crime (Assault, Violence against individual, office bullying)',
                        'source' => 'Contact with aggrieved and unsatisfied customers, Breakdown of social order, lawlessness, riot, absence of government authority, Pressure Groups, violent or threatening protests against Company, people or asset',
                        'risk_level' => 'Medium',
                        'control' => "Ensure professionality while dealing with customers\nFollow Emergency Response Procedures\nUse negotiation skills and Counseling tactics\nEnsure Standby security personnel\nPost event dialogue",
                    ],
                    [
                        'nature' => 'Job Demand (Excessive work load)',
                        'source' => 'Poor job planning and inadequacy of Manpower, frequent deadlines, and poor work-life balance',
                        'risk_level' => 'Medium',
                        'control' => "Adequate planning of the job\nUtilization of annual leave\nTraining and development programs\nGood designed shift patterns or rosters",
                    ],
                ],
            ],

            'legal-department' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Ergonomic Injuries (Back pain, Eye strain)',
                        'source' => 'Prolonged document review, poor posture, extended computer use',
                        'risk_level' => 'Medium',
                        'control' => "Ergonomic workstation setup\nScheduled stretch breaks\nEye-care practices (20-20-20 rule)\nStaff awareness training",
                    ],
                    [
                        'nature' => 'Psychosocial Risk (Stress, burnout)',
                        'source' => 'High workload, tight legal deadlines, prolonged case pressure',
                        'risk_level' => 'Medium',
                        'control' => "Workload balancing\nPriority planning\nWellness support and leave utilization\nRegular supervisor check-ins",
                    ],
                    [
                        'nature' => 'Information Security/Confidentiality Breach',
                        'source' => 'Unauthorized access to legal documents, unsecured file sharing',
                        'risk_level' => 'High',
                        'control' => "Document access controls\nSecure storage and disposal\nConfidentiality compliance training\nUse approved secure channels only",
                    ],
                    [
                        'nature' => 'Violent Crime (Assault, threats against personnel)',
                        'source' => 'Disputes, aggrieved parties, high-tension engagements',
                        'risk_level' => 'Medium',
                        'control' => "Professional de-escalation techniques\nEmergency response procedures\nSecurity support for sensitive engagements\nIncident reporting and post-event support",
                    ],
                ],
            ],

            'regulatory' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Road Traffic (Vehicle accident)',
                        'source' => 'Travel to regulatory agencies and compliance inspection locations',
                        'risk_level' => 'Medium',
                        'control' => "Use roadworthy vehicles\nDefensive driving practices\nJourney management planning\nCompliance with traffic regulations",
                    ],
                    [
                        'nature' => 'Operational Site Exposure (Electrical and physical hazards)',
                        'source' => 'Visits to substations, plants, and field operational sites',
                        'risk_level' => 'High',
                        'control' => "Follow site induction requirements\nUse required PPE\nMaintain safe approach distances\nComply with permit and escort requirements",
                    ],
                    [
                        'nature' => 'Weather Condition (Lightning, heavy rain, extreme heat)',
                        'source' => 'Outdoor inspections during adverse weather',
                        'risk_level' => 'Low',
                        'control' => "Suspend non-essential outdoor tasks in adverse weather\nToolbox planning before visits\nHydration and heat-stress controls",
                    ],
                    [
                        'nature' => 'Job Demand (Excessive workload)',
                        'source' => 'Regulatory filing deadlines and multi-stakeholder reporting pressure',
                        'risk_level' => 'Medium',
                        'control' => "Advance compliance calendar planning\nResource allocation\nQuality review checkpoints\nWork-rest scheduling",
                    ],
                ],
            ],

            'operations' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Electricity (Electrocution, induction, electric flash)',
                        'source' => 'Contact with energized equipment and overhead/underground systems',
                        'risk_level' => 'High',
                        'control' => "Outage and isolation procedures\nTemporary grounding\nUse insulated tools and PPE\nFollow approved switching procedures",
                    ],
                    [
                        'nature' => 'Mechanical/Moving Equipment Injuries',
                        'source' => 'Rotating machinery, lifting equipment, and moving operational assets',
                        'risk_level' => 'High',
                        'control' => "Pre-use inspection of equipment\nCompetent operators only\nLock-out/tag-out controls\nMaintain exclusion zones",
                    ],
                    [
                        'nature' => 'Height Difference (Falls from height)',
                        'source' => 'Work on poles, ladders, and elevated platforms',
                        'risk_level' => 'High',
                        'control' => "Use certified ladders and harnesses\nAnchor and fall-arrest systems\nPre-task risk assessment\nSupervision and buddy system",
                    ],
                    [
                        'nature' => 'Road Traffic (Vehicle accident)',
                        'source' => 'Operational travel for field interventions and emergency response',
                        'risk_level' => 'Medium',
                        'control' => "Defensive driving\nFleet maintenance\nFatigue management\nJourney authorization procedures",
                    ],
                ],
            ],

            'strategy' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Ergonomic Injuries (Back pain, neck strain, eye strain)',
                        'source' => 'Long-duration desk work, presentations, and analytics sessions',
                        'risk_level' => 'Medium',
                        'control' => "Ergonomic seating and monitor setup\nMicro-breaks and stretching\nVisual rest routines\nWorkstation assessments",
                    ],
                    [
                        'nature' => 'Psychosocial Risk (Stress, fatigue)',
                        'source' => 'Strategic deadlines, executive reporting pressure, prolonged meetings',
                        'risk_level' => 'Medium',
                        'control' => "Task prioritization\nClear escalation pathways\nReasonable meeting schedules\nWork-life balance initiatives",
                    ],
                    [
                        'nature' => 'Road Traffic (Vehicle accident)',
                        'source' => 'Business travel for stakeholder engagements and strategy sessions',
                        'risk_level' => 'Medium',
                        'control' => "Journey planning\nUse designated drivers where necessary\nVehicle checks\nCompliance with speed and safety rules",
                    ],
                    [
                        'nature' => 'Information Security Risk',
                        'source' => 'Handling sensitive strategic documents and planning data',
                        'risk_level' => 'High',
                        'control' => "Role-based access controls\nSecure collaboration tools\nData classification and retention controls\nCybersecurity awareness",
                    ],
                ],
            ],

            'finance' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Ergonomic Injuries (Back pain, repetitive strain)',
                        'source' => 'Extended accounting and reconciliation activities on computer systems',
                        'risk_level' => 'Medium',
                        'control' => "Ergonomic workstation standards\nAlternating tasks\nStretch breaks\nPosture and ergonomics training",
                    ],
                    [
                        'nature' => 'Psychosocial Risk (Stress and mental fatigue)',
                        'source' => 'Period-end closures, audits, and reporting deadlines',
                        'risk_level' => 'Medium',
                        'control' => "Planning around reporting cycles\nAdequate staffing\nWellness and support resources\nManagerial workload reviews",
                    ],
                    [
                        'nature' => 'Security Threat (Fraud/robbery risk)',
                        'source' => 'Handling financial instruments, payment approvals, and sensitive financial records',
                        'risk_level' => 'High',
                        'control' => "Segregation of duties\nMulti-level approval controls\nSecure document handling\nIncident escalation procedures",
                    ],
                    [
                        'nature' => 'Slips, Trips, and Falls',
                        'source' => 'Office clutter, wet surfaces, and poor housekeeping',
                        'risk_level' => 'Low',
                        'control' => "Maintain tidy walkways\nPrompt cleanup of spills\nRoutine office inspections\nSafe storage practices",
                    ],
                ],
            ],

            'internal-audit' => [
                'statement' => $baseStatement,
                'hazards' => [
                    [
                        'nature' => 'Road Traffic (Vehicle accident)',
                        'source' => 'Travel to branches and operational sites for audit assignments',
                        'risk_level' => 'Medium',
                        'control' => "Journey management procedures\nVehicle maintenance checks\nDefensive driving\nTravel risk assessment",
                    ],
                    [
                        'nature' => 'Violent Crime (Assault, threats against personnel)',
                        'source' => 'Contentious audit interactions with dissatisfied stakeholders',
                        'risk_level' => 'Medium',
                        'control' => "Professional communication and de-escalation\nEscalation protocol adherence\nSecurity support for high-risk engagements\nIncident documentation",
                    ],
                    [
                        'nature' => 'Ergonomic Injuries (Back pain, eye strain)',
                        'source' => 'Prolonged report writing, file review, and data analysis',
                        'risk_level' => 'Medium',
                        'control' => "Ergonomic workstation setup\nScheduled movement breaks\nEye strain prevention routines\nTask rotation where feasible",
                    ],
                    [
                        'nature' => 'Information Security/Confidentiality Breach',
                        'source' => 'Exposure to sensitive records and audit findings',
                        'risk_level' => 'High',
                        'control' => "Strict access control\nSecure file transfer and storage\nConfidential handling procedures\nPeriodic compliance checks",
                    ],
                ],
            ],
        ];
    }
}
