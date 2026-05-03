<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Enums;

/**
 * Standard SonarQube Metrics
 */
enum Metric: string
{
    // Complexity
    /** Cognitive complexity */
    case COGNITIVE_COMPLEXITY = 'cognitive_complexity';

    /** Cyclomatic complexity */
    case COMPLEXITY = 'complexity';

    // Coverage
    /** Condition coverage */
    case BRANCH_COVERAGE = 'branch_coverage';

    /** Conditions to cover */
    case CONDITIONS_TO_COVER = 'conditions_to_cover';

    /** Coverage by tests */
    case COVERAGE = 'coverage';

    /** Line coverage */
    case LINE_COVERAGE = 'line_coverage';

    /** Lines to cover */
    case LINES_TO_COVER = 'lines_to_cover';

    /** Condition coverage of new/changed code */
    case NEW_BRANCH_COVERAGE = 'new_branch_coverage';

    /** Conditions to cover on new code */
    case NEW_CONDITIONS_TO_COVER = 'new_conditions_to_cover';

    /** Coverage of new/changed code */
    case NEW_COVERAGE = 'new_coverage';

    /** Line coverage of added/changed code */
    case NEW_LINE_COVERAGE = 'new_line_coverage';

    /** Lines to cover on new code */
    case NEW_LINES_TO_COVER = 'new_lines_to_cover';

    // Duplications
    /** Duplicated blocks */
    case DUPLICATED_BLOCKS = 'duplicated_blocks';

    /** Duplicated files */
    case DUPLICATED_FILES = 'duplicated_files';

    /** Duplicated lines */
    case DUPLICATED_LINES = 'duplicated_lines';

    /** Duplicated lines balanced by statements */
    case DUPLICATED_LINES_DENSITY = 'duplicated_lines_density';

    /** Duplication details */
    case DUPLICATIONS_DATA = 'duplications_data';

    /** Duplicated blocks on new code */
    case NEW_DUPLICATED_BLOCKS = 'new_duplicated_blocks';

    /** Duplicated Lines on New Code */
    case NEW_DUPLICATED_LINES = 'new_duplicated_lines';

    /** Duplicated lines (%) on new code balanced by statements */
    case NEW_DUPLICATED_LINES_DENSITY = 'new_duplicated_lines_density';

    // General
    /** The project detailed status with regard to its quality gate */
    case QUALITY_GATE_DETAILS = 'quality_gate_details';

    // Issues
    /** Accepted issues */
    case ACCEPTED_ISSUES = 'accepted_issues';

    /** Blocker issues */
    case BLOCKER_VIOLATIONS = 'blocker_violations';

    /** Confirmed issues */
    case CONFIRMED_ISSUES = 'confirmed_issues';

    /** Critical issues */
    case CRITICAL_VIOLATIONS = 'critical_violations';

    /** False positive issues */
    case FALSE_POSITIVE_ISSUES = 'false_positive_issues';

    /** Accepted issues with blocker or high impact */
    case HIGH_IMPACT_ACCEPTED_ISSUES = 'high_impact_accepted_issues';

    /** Info issues */
    case INFO_VIOLATIONS = 'info_violations';

    /** Major issues */
    case MAJOR_VIOLATIONS = 'major_violations';

    /** Minor issues */
    case MINOR_VIOLATIONS = 'minor_violations';

    /** New accepted issues */
    case NEW_ACCEPTED_ISSUES = 'new_accepted_issues';

    /** New Blocker issues */
    case NEW_BLOCKER_VIOLATIONS = 'new_blocker_violations';

    /** New Critical issues */
    case NEW_CRITICAL_VIOLATIONS = 'new_critical_violations';

    /** New High Severity issues */
    case NEW_SOFTWARE_QUALITY_HIGH_ISSUES = 'new_software_quality_high_issues';

    /** New Info issues */
    case NEW_INFO_VIOLATIONS = 'new_info_violations';

    /** New Info Severity issues */
    case NEW_SOFTWARE_QUALITY_INFO_ISSUES = 'new_software_quality_info_issues';

    /** New issues */
    case NEW_VIOLATIONS = 'new_violations';

    /** New Major issues */
    case NEW_MAJOR_VIOLATIONS = 'new_major_violations';

    /** New Medium Severity issues */
    case NEW_SOFTWARE_QUALITY_MEDIUM_ISSUES = 'new_software_quality_medium_issues';

    /** New Minor issues */
    case NEW_MINOR_VIOLATIONS = 'new_minor_violations';

    /** Open issues */
    case OPEN_ISSUES = 'open_issues';

    /** Count of issues that have a flag Prioritized Rule */
    case PRIORITIZED_RULE_ISSUES = 'prioritized_rule_issues';

    /** Blocker Severity issues */
    case SOFTWARE_QUALITY_BLOCKER_ISSUES = 'software_quality_blocker_issues';

    /** High Severity issues */
    case SOFTWARE_QUALITY_HIGH_ISSUES = 'software_quality_high_issues';

    /** Info Severity issues */
    case SOFTWARE_QUALITY_INFO_ISSUES = 'software_quality_info_issues';

    /** Medium Severity issues */
    case SOFTWARE_QUALITY_MEDIUM_ISSUES = 'software_quality_medium_issues';

    /** Low Severity issues */
    case SOFTWARE_QUALITY_LOW_ISSUES = 'software_quality_low_issues';

    /** Issues */
    case VIOLATIONS = 'violations';

    // Maintainability
    /** Code Smells */
    case CODE_SMELLS = 'code_smells';

    /** Effort to reach maintainability rating A */
    case EFFORT_TO_REACH_MAINTAINABILITY_RATING_A = 'effort_to_reach_maintainability_rating_a';

    /** Maintainability issues */
    case MAINTAINABILITY_ISSUES = 'maintainability_issues';

    /** New Code Smells */
    case NEW_CODE_SMELLS = 'new_code_smells';

    /** New maintainability issues */
    case NEW_MAINTAINABILITY_ISSUES = 'new_maintainability_issues';

    /** Maintainability Rating on New Code */
    case NEW_MAINTAINABILITY_RATING = 'new_maintainability_rating';

    /** Total effort (in minutes) to fix all the maintainability issues on new code on the component and therefore to comply to all the requirements. */
    case NEW_SOFTWARE_QUALITY_MAINTAINABILITY_REMEDIATION_EFFORT = 'new_software_quality_maintainability_remediation_effort';

    /** Added technical debt */
    case NEW_TECHNICAL_DEBT = 'new_technical_debt';

    /** Maintainability rating */
    case SOFTWARE_QUALITY_MAINTAINABILITY_RATING = 'software_quality_maintainability_rating';

    /** A-to-E rating based on the technical debt ratio */
    case SQALE_RATING = 'sqale_rating';

    // Reliability
    /** Bugs */
    case BUGS = 'bugs';

    /** New Bugs */
    case NEW_BUGS = 'new_bugs';

    /** New reliability issues */
    case NEW_RELIABILITY_ISSUES = 'new_reliability_issues';

    /** New Reliability Issues */
    case NEW_SOFTWARE_QUALITY_RELIABILITY_ISSUES = 'new_software_quality_reliability_issues';

    // Security
    /** New security issues */
    case NEW_SECURITY_ISSUES = 'new_security_issues';

    /** New Security Issues */
    case NEW_SOFTWARE_QUALITY_SECURITY_ISSUES = 'new_software_quality_security_issues';

    /** New Vulnerabilities */
    case NEW_VULNERABILITIES = 'new_vulnerabilities';

    // SecurityReview
    /** New Security Hotspots */
    case NEW_SECURITY_HOTSPOTS = 'new_security_hotspots';

    // Size
    /** Classes */
    case CLASSES = 'classes';

    /** Number of comment lines */
    case COMMENT_LINES = 'comment_lines';

    /** Comments balanced by ncloc + comment lines */
    case COMMENT_LINES_DENSITY = 'comment_lines_density';

    /** Number of files */
    case FILES = 'files';

    /** Functions */
    case FUNCTIONS = 'functions';

    /** Number of generated lines */
    case GENERATED_LINES = 'generated_lines';

    /** Generated non Commenting Lines of Code */
    case GENERATED_NCLOC = 'generated_ncloc';

    /** Lines */
    case LINES = 'lines';

    /** Non commenting lines of code */
    case NCLOC = 'ncloc';

    /** Non Commenting Lines of Code Distributed By Language */
    case NCLOC_LANGUAGE_DISTRIBUTION = 'ncloc_language_distribution';

    /** New lines */
    case NEW_LINES = 'new_lines';

    /** Number of project branches */
    case PROJECTS = 'projects';

    // Legacy/Uncategorized (from previous version)
    case RELIABILITY_RATING = 'reliability_rating';
    case RELIABILITY_REMEDIATION_EFFORT = 'reliability_remediation_effort';
    case SECURITY_RATING = 'security_rating';
    case SECURITY_REMEDIATION_EFFORT = 'security_remediation_effort';
    case SECURITY_HOTSPOTS = 'security_hotspots';
    case SECURITY_REVIEW_RATING = 'security_review_rating';
    case SECURITY_HOTSPOTS_REVIEWED = 'security_hotspots_reviewed';
    case SQALE_INDEX = 'sqale_index';
    case SQALE_DEBT_RATIO = 'sqale_debt_ratio';
    case TESTS = 'tests';
    case TEST_ERRORS = 'test_errors';
    case TEST_FAILURES = 'test_failures';
    case TEST_SUCCESS_DENSITY = 'test_success_density';
    case DIRECTORIES = 'directories';
    case ALERT_STATUS = 'alert_status';
}
