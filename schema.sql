-- USERS TABLE
-- This table is used to store user information for the application.
-- It includes fields for user ID, username, role, and password.
CREATE TABLE users (
    user_id INT IDENTITY(1,1) NOT NULL,
    username NVARCHAR(100),
    role NVARCHAR(50),
    password NVARCHAR(255)
);
GO   
-- STRATEGIC RISK REGISTER 
-- This table is used to store strategic risks, their details, and associated controls.
-- It includes fields for inherent and residual risk assessments, treatment options, and status.
CREATE TABLE StrategicRiskRegister(
	RiskID INT IDENTITY(1,1) NOT NULL,
	Objective TEXT,
	Description TEXT,
	Category VARCHAR(100),
	Causes TEXT,
	Consequence TEXT,
  InherentLikelihood VARCHAR(50),
  InherentImpact VARCHAR(50),
  InherentScore VARCHAR(50),
  Controls TEXT,
	ControlRating VARCHAR(50),
  ControlAssessmentRating NVARCHAR(50),
  ControlEffectiveness VARCHAR(10),
  ControlAssessmentComments NVARCHAR(255),
  ControlReviewer NVARCHAR(100),
  ControlReviewDate DATE,
	ResidualLikelihood VARCHAR(50),
	ResidualImpact VARCHAR(50),
	ResidualScore VARCHAR(50),
  ResidualStatus VARCHAR(50) DEFAULT 'Pending Review',
  ResidualRiskLastReviewed DATETIME NULL,
	TreatmentOptions VARCHAR(100),
	TreatmentActions TEXT,
	Timeframe date,
	RiskOwner VARCHAR(100),
	Status VARCHAR(50)
);
GO
-- STRATEGIC OBJECTIVES
-- This table stores the strategic objectives of the organization
-- which can be linked to risks in the Strategic Risk Register.
CREATE TABLE StrategicObjectives (
	id INT IDENTITY(1,1) NOT NULL,
	name NVARCHAR(255),
);
GO
-- RISK SOURCES TABLE
-- This table stores the sources of risks, such as internal, external, operational, etc.
CREATE TABLE risk_sources (
    id INT IDENTITY(1,1) NOT NULL,
    name NVARCHAR(100),
    parent_id INT NULL,
    created_by NVARCHAR(100),
    created_at DATETIME DEFAULT GETDATE()
);
GO
-- RISK CATEGORIES TABLE
-- This table stores the categories of risks, allowing for hierarchical categorization
-- such as Operational, Financial, Strategic, Compliance, etc.
CREATE TABLE risk_categories (
    id INT IDENTITY(1,1) NOT NULL,
    name NVARCHAR(100),
    parent_id INT NULL,
    created_by NVARCHAR(100),
    created_at DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (parent_id) REFERENCES risk_categories(id)
);
GO
-- CONTROLS TABLE
-- This table stores information about controls that can be applied to mitigate risks
-- such as policies, procedures, technical controls, etc.
CREATE TABLE controls (
    id INT IDENTITY(1,1) NOT NULL,
    description TEXT,
);
GO
-- CONTROL RATING
-- This table stores the different ratings for controls
-- such as Effective, Partially Effective, Ineffective, etc.
CREATE TABLE ControlRatings (
	id INT IDENTITY(1,1) NOT NULL,
	rating NVARCHAR(50)
);
GO
-- LIKELIHOOD
-- This table stores the different levels of likelihood for risks
-- such as Low, Medium, High, etc.
CREATE TABLE LikelihoodLevels (
	id INT IDENTITY(1,1) NOT NULL,
	level NVARCHAR(50)
);
GO
-- IMPACT
-- This table stores the different levels of impact for risks
-- such as Low, Medium, High, Critical, etc.
CREATE TABLE ImpactLevels (
	id INT IDENTITY(1,1) NOT NULL,
	level NVARCHAR(50)
);
GO
-- RISK STATUSES    
-- This table stores the different statuses a risk can have
-- such as Open, Closed, Under Review, etc.
CREATE TABLE RiskStatuses (
	id INT IDENTITY(1,1) NOT NULL,
	status NVARCHAR(50)
);
GO
-- Regulation table
-- This table stores information about regulations that may apply to risks
-- such as ISO standards, NIST guidelines, GDPR, etc.
CREATE TABLE Regulations (
  RegulationID INT IDENTITY(1,1) NOT NULL,
  RegulationName VARCHAR(255) NOT NULL,
  Description TEXT,
  Authority VARCHAR(255), -- e.g., ISO, NIST, GDPR
  RequirementType VARCHAR(255), -- e.g., Legal, Compliance, Internal Policy
);
GO
-- Mapping table
-- This table maps risks to regulations, allowing for multiple regulations per risk
-- and multiple risks per regulation
CREATE TABLE RiskRegulationMapping (
  MappingID INT IDENTITY(1,1) NOT NULL,
  RiskID INT FOREIGN KEY REFERENCES StrategicRiskRegister(RiskID),
  RegulationID INT FOREIGN KEY REFERENCES Regulations(RegulationID)
);
GO
-- INCIDENTS TABLE
CREATE TABLE Incidents (
    IncidentID INT IDENTITY(1,1) NOT NULL,
    RiskID INT NOT NULL,
    IncidentDate DATE NOT NULL,
    Description NVARCHAR(MAX) NOT NULL,
    Department NVARCHAR(100),
    ReportedBy NVARCHAR(100),
    Severity NVARCHAR(20), -- e.g. Low, Medium, High
    Status NVARCHAR(50) DEFAULT 'New', -- e.g. New, Investigating, Resolved
    RootCause NVARCHAR(MAX),
    ActionTaken NVARCHAR(MAX),
    ReportedAt DATETIME DEFAULT GETDATE(),
    FOREIGN KEY (RiskID) REFERENCES StrategicRiskRegister(RiskID)
);
GO
-- COMPLIANCE CHECKLIST
-- This table is used to track compliance with regulations for each risk
CREATE TABLE ComplianceChecklist (
	ChecklistID INT IDENTITY(1,1) NOT NULL,
	RiskID INT NOT NULL,
	RegulationID INT NOT NULL,
	Status nvarchar(50) NOT NULL,
	Remarks nvarchar(255) NULL,
	SubmittedBy nvarchar(100) NULL, -- Compliant, Non-Compliant, Pending
	SubmittedAt DATETIME DEFAULT GETDATE(),
  FOREIGN KEY(RiskID) REFERENCES StrategicRiskRegister(RiskID),
  FOREIGN KEY (RegulationID) REFERENCES Regulations(RegulationID)
);
GO
-- RISK TREATMENT PLANS
-- This table is used to manage risk treatment plans for each risk
CREATE TABLE RiskTreatmentPlans (
    TreatmentID INT IDENTITY(1,1) NOT NULL,
    RiskID VARCHAR(20) FOREIGN KEY REFERENCES StrategicRiskRegister(RiskID),
    Strategy VARCHAR(50),
    ActionPlan TEXT,
    ResponsiblePerson VARCHAR(100),
    Deadline DATE,
    ProgressStatus VARCHAR(50),
    TreatmentStatus VARCHAR(50),
    CreatedAt DATETIME DEFAULT GETDATE()
);
GO
--AUDIT LOGS SQL
-- This table is used to store audit logs for actions performed in the application
-- It includes fields for username, action performed, IP address, and timestamp.
CREATE TABLE audit_logs_sql (
  id INT IDENTITY(1,1) NOT NULL,
  username VARCHAR(100),
  action VARCHAR(255),
  ip_address VARCHAR(45),
  timestamp DATETIME DEFAULT GETDATE()
);
GO
