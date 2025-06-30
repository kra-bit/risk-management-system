-- USERS TABLE
CREATE TABLE users (
    user_id INT PRIMARY KEY IDENTITY(1,1),
    username NVARCHAR(100),
    role NVARCHAR(50),
    password NVARCHAR(255)
);
GO   
-- STRATEGIC RISK REGISTER 
CREATE TABLE StrategicRiskRegister(
	RiskID VARCHAR(20) PRIMARY KEY,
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
CREATE TABLE StrategicObjectives (
	id INT PRIMARY KEY IDENTITY(1,1),
	name NVARCHAR(255),
);
GO
-- RISK CATEGORIES TABLE
CREATE TABLE risk_categories (
    id INT PRIMARY KEY IDENTITY(1,1),
    name NVARCHAR(100),
    parent_id INT NULL,
    FOREIGN KEY (parent_id) REFERENCES risk_categories(id)
);
GO
-- CONTROLS TABLE
CREATE TABLE controls (
    id INT PRIMARY KEY IDENTITY(1,1),
    description TEXT,
    effectiveness_score INT,
    FOREIGN KEY (risk_id) REFERENCES risks(id)
);
GO
-- CONTROL RATING
CREATE TABLE ControlRatings (
	id INT PRIMARY KEY IDENTITY(1,1),
	rating NVARCHAR(50)
);
GO
-- LIKELIHOOD
CREATE TABLE LikelihoodLevels (
	id INT PRIMARY KEY IDENTITY(1,1),
	level NVARCHAR(50)
);
GO
-- IMPACT
CREATE TABLE ImpactLevels (
	id INT PRIMARY KEY IDENTITY(1,1),
	level NVARCHAR(50)
);
GO
-- RISK STATUSES    
CREATE TABLE RiskStatuses (
	id INT PRIMARY KEY IDENTITY(1,1),
	status NVARCHAR(50)
);
GO
-- Regulation table
CREATE TABLE Regulations (
  RegulationID INT PRIMARY KEY IDENTITY(1,1),
  RegulationName VARCHAR(255) NOT NULL,
  Description TEXT,
  Authority VARCHAR(255), -- e.g., ISO, NIST, GDPR
  RequirementType VARCHAR(255), -- e.g., Legal, Compliance, Internal Policy
);
GO
-- Mapping table
CREATE TABLE RiskRegulationMapping (
  MappingID INT PRIMARY KEY IDENTITY(1,1),
  RiskID INT FOREIGN KEY REFERENCES StrategicRiskRegister(RiskID),
  RegulationID INT FOREIGN KEY REFERENCES Regulations(RegulationID)
);
GO
-- INCIDENTS TABLE
CREATE TABLE Incidents (
    IncidentID INT IDENTITY(1,1) PRIMARY KEY,
    RiskID VARCHAR(20) NOT NULL,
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
CREATE TABLE ComplianceChecklist (
  ChecklistID INT PRIMARY KEY IDENTITY(1,1),
  RegulationID INT FOREIGN KEY REFERENCES Regulations(RegulationID),
  ControlPoint TEXT NOT NULL,
  Status VARCHAR(50), -- Compliant, Non-Compliant, Pending
  AssignedTo VARCHAR(100),
  DueDate DATE
);
GO
-- RISK TREATMENT PLANS
-- risk_treatment_plans table
CREATE TABLE RiskTreatmentPlans (
    TreatmentID INT PRIMARY KEY IDENTITY(1,1),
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
CREATE TABLE audit_logs_sql (
  id INT IDENTITY(1,1) PRIMARY KEY,
  username VARCHAR(100),
  action VARCHAR(255),
  ip_address VARCHAR(45),
  timestamp DATETIME DEFAULT GETDATE()
);
GO
