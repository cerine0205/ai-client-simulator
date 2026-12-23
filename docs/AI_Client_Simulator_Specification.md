# AI Client Simulator

**Software Project Specification**

Version 1.0

Prepared by:\
**Cerine Aljahdali**

18 September 2026

## Table of Contents

- [1. Project Overview](#1-project-overview)
  - [1.1 Project Description](#11-project-description)
  - [1.2 Problem Statement](#12-problem-statement)
  - [1.3 Project Objectives](#13-project-objectives)
  - [1.4 Target Users](#14-target-users)
- [2. System Workflow](#2-system-workflow)
  - [2.1 Main Flow](#21-main-flow)
- [3. System Requirements](#3-system-requirements)
- [4. AI Design](#4-ai-design)
  - [4.1 AI Client Behavior](#41-ai-client-behavior)
  - [4.2 Requirement Discovery](#42-requirement-discovery)
  - [4.3 AI Requirement Evaluation](#43-ai-requirement-evaluation)
  - [4.4 AI Evaluation Failure Handling](#44-ai-evaluation-failure-handling)
  - [4.5 AI Client Response Failure Handling](#45-ai-client-response-failure-handling)
  - [4.6 AI Rules and Limitations](#46-ai-rules-and-limitations)
- [5. System Design](#5-system-design)
  - [5.1 Use Case Modelling](#51-use-case-modelling)
    - [5.1.1 Use Case Descriptions](#511-use-case-descriptions)
    - [5.1.2 Use Case Diagram](#512-use-case-diagram)
  - [5.2 Activity Diagram](#52-activity-diagram)
  - [5.3 AI Client Conversation Sequence Modelling](#53-ai-client-conversation-sequence-modelling)
    - [5.3.1 Scenario Description](#531-scenario-description)
    - [5.3.2 Sequence Diagram](#532-sequence-diagram)
  - [5.4 System Architecture](#54-system-architecture)
    - [5.4.1 Technologies](#541-technologies)
    - [5.4.2 Architecture Overview](#542-architecture-overview)
  - [5.5 UML Class Diagram](#55-uml-class-diagram)
  - [5.6 Database Design](#56-database-design)
    - [5.6.1 Entity Relationship Diagram (ERD)](#561-entity-relationship-diagram-erd)
    - [5.6.2 Entity Overview](#562-entity-overview)
- [6. API Overview](#6-api-overview)
  - [6.1 Authentication](#61-authentication)
  - [6.2 Domains](#62-domains)
  - [6.3 Project Ideas](#63-project-ideas)
  - [6.4 Projects](#64-projects)
  - [6.5 Client Conversation](#65-client-conversation)
  - [6.6 Requirements](#66-requirements)
  - [6.7 Submissions](#67-submissions)
  - [6.8 Evaluation](#68-evaluation)
  - [6.9 External API Integration](#69-external-api-integration)
- [7. Design Decisions](#7-design-decisions)

## 1. Project Overview

### 1.1 Project Description

AI Client Simulator is an AI-powered training platform designed to help student teams practice client communication and software requirements elicitation through simulated project scenarios.

Teams select a project domain, receive project proposals from simulated clients, and interact with an AI client to discover and clarify requirements. The platform also supports requirement tracking and AI-assisted evaluation of submitted project evidence.

### 1.2 Problem Statement

Software development students often gain experience in technical implementation but have limited opportunities to practice communicating with clients and identifying their requirements.

Real client interactions are not always accessible in educational environments. AI Client Simulator addresses this gap by providing a simulated environment where students can practice asking questions, clarifying expectations, and understanding client needs before and during project development.

### 1.3 Project Objectives

The main objectives of AI Client Simulator are:

- Provide a realistic environment for practicing client communication.

- Develop students’ ability to discover and clarify software requirements through focused questions.

- Encourage effective requirement elicitation within a limited client discussion.

- Support students in organizing and tracking project requirements during development.

- Provide AI-assisted evaluation and requirement-specific feedback to help students improve their implementations.

### 1.4 Target Users

The primary users of the platform are students and beginner software developers who want to practice interacting with clients and managing project requirements.

The platform can also be used as a training tool in software development courses, workshops, or bootcamps that focus on client communication and requirements gathering.

## 2. System Workflow

The system workflow describes the main journey of a student team, from account creation and project selection to client interaction, implementation, and evaluation.

### 2.1 Main Flow

1.  The team registers or logs into its shared account.

2.  The team selects a project domain.

3.  The system suggests a random project idea associated with a simulated client, excluding ideas previously accepted by the team.

4.  The team accepts the suggested idea or rejects it to receive another suggestion. Rejected ideas are excluded during the current selection round. When no ideas remain available, the team may restart the round using previously rejected ideas.

5.  Upon acceptance, the system creates a project and starts an AI client discussion.

6.  The team communicates with the AI client to discover predefined hidden requirements while the system tracks discovery progress.

7.  The discussion ends manually or when the message limit is reached. The system then reveals all predefined requirements and identifies which were discovered or missed.

8.  The team develops the project and tracks the development status of its finalized requirements.

9.  The team submits implementation evidence using images, descriptions, and requirement associations.

10. The AI evaluates eligible requirements individually, and the backend determines the overall submission result.

11. If revisions are required, the team updates its implementation and resubmits evidence for requirements that have not passed.

12. The process continues until all requirements pass or the submission limit is reached. Previous submissions and evaluations remain available for review.


## 3. System Requirements

| **Main Ref. ID** | **Sub Ref. ID** | **Description** |
| --- | --- | --- |
| **F1** | | The system shall allow teams to register and access shared accounts. |
| | F1.1 | The system shall allow a team to register an account by providing a team name, a valid and unique email address, and a password. The system shall require passwords to contain at least 12 characters and reject passwords found in known data breaches. |
| | F1.2 | The system shall allow a registered team to log in using its email address and password. The team shall remain authenticated until its authentication session expires or the team logs out. |
| | F1.3 | The system shall allow an authenticated team to log out by terminating its current authentication session. |
| **F2** | | The system shall allow teams to select project domains and manage project ideas. |
| | F2.1 | The system shall display available project domains and allow the team to select a domain of interest. |
| | F2.2 | The system shall randomly select and display a project idea associated with the selected domain, presented through its associated client. |
| | F2.3 | The system shall exclude project ideas that the authenticated team has previously accepted and used to create projects. |
| | F2.4 | If no project ideas remain available in the current selection round, the system shall inform the team and offer to restart the selection round using previously rejected ideas. If no eligible ideas exist in the selected domain, the system shall inform the team that no project ideas are available. |
| | F2.5 | The system shall allow the team to accept or reject a suggested project idea. |
| | F2.6 | If the team rejects a suggested project idea, the system shall exclude it from further suggestions during the current selection round and suggest another random eligible idea from the same domain. Previously rejected ideas shall become available again only when the team agrees to restart the selection round. |
| | F2.7 | If the team accepts an idea, the system shall create a project associated with the team and the selected project idea. |
| | F2.8 | The system shall allow each team to have only one active project at a time. A team shall not be permitted to create a new project while another project is active. Once the active project is marked as completed, the team may create a new project. |
| **F3** | | The system shall provide predefined requirements and an AI client conversation for each project. |
| | F3.1 | Each project idea shall have 4–5 predefined client requirements, which shall remain hidden from the team during the discussion and be available to the AI client as project context. |
| | F3.2 | The system shall provide a chat interface for communication between the team and an AI-generated client regarding the selected project. |
| | F3.3 | The AI client shall respond based on the project idea, predefined requirements, and conversation context. |
| | F3.4 | The AI client shall behave as a cooperative client without directly revealing all predefined requirements or introducing requirements outside the predefined project scope. |
| | F3.5 | The system shall store all messages exchanged between the team and the AI client, associating each message with its project and storing its sender and content. |
| | F3.6 | The system shall limit each project discussion to 15 team-sent messages, track the number used, and prevent additional messages when the limit is reached. |
| **F4** | | The system shall track requirement discovery and manage discussion completion. |
| | F4.1 | During the discussion, the system shall track which predefined requirements have been discovered through the team’s questions and clarifications. |
| | F4.2 | The AI client operation shall identify newly discovered requirements in the same AI response used to generate the client reply. |
| | F4.3 | The system shall display the number of discovered requirements out of the total predefined requirements without revealing undiscovered requirements. |
| | F4.4 | The system shall allow the team to manually end the discussion before reaching the message limit, after requesting confirmation. |
| | F4.5 | The discussion shall automatically end after the AI successfully responds to the fifteenth team message. |
| | F4.6 | Once the discussion ends, the conversation shall become read-only and the team shall not be able to send additional messages. |
| | F4.7 | After the discussion ends, the system shall display all predefined requirements, indicating which were discovered and which were missed. |
| | F4.8 | All predefined requirements associated with the selected project idea shall become finalized project requirements, including those not discovered during the discussion. |
| **F5** | | The system shall display and manage finalized project requirements. |
| | F5.1 | The project dashboard shall display all finalized requirements, including their titles, descriptions, development statuses, and evaluation statuses. |
| | F5.2 | Each project requirement shall maintain a separate evaluation status of Not Evaluated, Passed, or Needs Revision, updated based on AI evaluation results and independent of the team-controlled development status. |
| | F5.3 | The system shall allow the team to update each finalized requirement’s development status to Not Started, In Progress, or Completed without modifying the requirement’s content. |
| **F6** | | The system shall allow teams to submit and manage project evidence. |
| | F6.1 | The system shall allow the team to create a project submission containing evidence of the implemented project, with a maximum of five submissions per project. |
| | F6.2 | Each submission shall be stored separately and shall not be editable after being created for evaluation. |
| | F6.3 | The system shall require each submission to contain at least one evidence image, with a maximum of 10 images per submission. |
| | F6.4 | Each image may include an optional description explaining the demonstrated functionality and shall be associated with one or more project requirements selected by the team. |
| | F6.5 | Each image shall be no larger than 5 MB and shall use PNG, JPG, or JPEG format. |
| | F6.6 | For resubmission, the team shall only be able to associate new evidence with requirements that require reevaluation. |
| **F7** | | The system shall evaluate project submissions and manage revision attempts. |
| | F7.1 | The system shall use AI to evaluate each applicable project requirement individually using only the images and descriptions associated with that requirement in the current submission. |
| | F7.2 | For each evaluated requirement, the AI shall provide a Passed or Needs Revision status and requirement-specific feedback explaining the result. |
| | F7.3 | AI evaluation shall be based only on submitted evidence and shall not represent automated execution or technical testing of the project. |
| | F7.4 | The system shall determine and store an overall submission status of Accepted or Revision Required based on requirement evaluation results rather than generating it directly through AI. |
| | F7.5 | The submission shall be Accepted when all project requirements have Passed and Revision Required when one or more requirements need revision. |
| | F7.6 | If revisions are required, the system shall allow the team to modify the project and create a new submission containing new evidence for requirements marked Needs Revision. |
| | F7.7 | Requirements already marked Passed shall not be reevaluated in subsequent submissions. |
| | F7.8 | Previous submissions and their evaluations shall remain stored and associated with the project. |
| | F7.9 | The system shall automatically change the project status to Completed when all project requirements have Passed evaluation or when the fifth submission has been evaluated without achieving an Accepted result. |
| | F7.10 | Once a project is Completed, the system shall prevent further requirement development status updates and new submissions while allowing the team to view the project details, previous submissions, and evaluation results. The system shall display the Completed status within the project details page. |
| **F8** | | The system shall handle technical failures in AI operations. |
| | F8.1 | If an AI client response generation or submission evaluation request fails due to a technical error, the system shall automatically retry the operation once, allowing a maximum of two attempts in total. If both attempts fail, the system shall display a user-friendly error message and provide an option for the team to manually retry the failed operation. |
| | F8.2 | When retrying a failed AI client response, the system shall reuse the previously saved team message without creating a duplicate message or increasing the 15-message discussion limit. |
| | F8.3 | When retrying a failed submission evaluation, the system shall reuse the previously saved submission and its associated evidence images without requiring the team to upload the images again, create a new submission, or increase the submission count. |
| | F8.4 | The system shall preserve the failure status of AI operations and keep the corresponding manual retry option available after the team refreshes the page or returns to the project. |
| | F8.5 | The system shall record technical errors related to AI operations in system logs without exposing technical error details to the team. |
| | F8.6 | The system shall prevent the team from sending a new message while an existing AI client response is pending or has failed and requires retrying. |
| | F8.7 | The system shall prevent the team from creating a new submission while an existing submission evaluation is pending or has failed and requires retrying. |
| **F9** | | The system shall allow authenticated teams to view their projects. |
| | F9.1 | The system shall provide authenticated teams with a page for viewing their own projects. |
| | F9.2 | A team shall only be able to access projects belonging to its account. |
| **NF1** | | The system should provide reasonable performance during normal operations. |
| | NF1.1 | The system should provide reasonable response times during normal operations. |
| | NF1.2 | Standard operations, including retrieving projects, requirements, and messages, should be performed without unnecessary delays. |
| | NF1.3 | AI-related operations may require additional processing time, during which the system should provide appropriate loading feedback. |
| | NF1.4 | The system should handle image uploads efficiently within the defined submission limits. |
| **NF2** | | The system shall protect accounts, resources, uploaded files, and sensitive configuration. |
| | NF2.1 | Team passwords shall be securely hashed before being stored in the database. |
| | NF2.2 | Authentication shall be required to access protected team resources. |
| | NF2.3 | Authorization checks shall ensure that each team can only access its own projects and related data. |
| | NF2.4 | Uploaded evidence files shall be validated on the server to ensure that they use supported formats, do not exceed the permitted file size, meet the submission image-count limits, and are associated with at least one valid project requirement. |
| | NF2.5 | Sensitive configuration values, including API keys and database credentials, shall not be exposed to the frontend or committed to source code. |
| **NF3** | | The system should provide a clear and intuitive user interface. |
| | NF3.1 | The interface should be suitable for students and beginner developers and clearly communicate the current stage of the project workflow. |
| | NF3.2 | The chat interface should distinguish team messages from AI client messages and display requirement discovery progress. |
| | NF3.3 | The project dashboard should clearly present requirements and their development and evaluation statuses. |
| | NF3.4 | The submission interface should guide teams through uploading evidence and associating it with requirements. |
| | NF3.5 | Evaluation feedback, submission attempts, loading states, and error messages should be presented clearly to users. |
| **NF4** | | The system shall maintain reliable and consistent project data and operations. |
| | NF4.1 | Project data, conversations, requirement states, submissions, and evaluations shall remain stored and accessible. |
| | NF4.2 | The system shall preserve previous submissions and evaluation history without overwriting existing records. |
| | NF4.3 | Failed AI operations shall not be treated as successful or result in incomplete evaluation records. |
| | NF4.4 | The system shall support retrying failed AI operations without duplicating successful results or incorrectly consuming submission attempts. |
| | NF4.5 | The system shall maintain consistency between requirement evaluation statuses and overall submission results. |
| **NF5** | | The system should follow a maintainable architecture. |
| | NF5.1 | The backend should follow a modular and maintainable structure with consistent naming conventions. |
| | NF5.2 | AI-related operations should be separated from controllers and core business logic through a dedicated service. |
| | NF5.3 | The system should support future enhancements without requiring major changes to its core architecture. |
| **NF6** | | The system should support modern browsers, responsive layouts, and frontend-independent APIs. |
| | NF6.1 | The application should support current stable versions of major modern web browsers. |
| | NF6.2 | The interface should be responsive across desktop, tablet, and mobile screen sizes. |
| | NF6.3 | The backend API should remain independent of a specific frontend implementation where possible. |

*Table 1: System Requirements*

## 4. AI Design

This section defines the behavior, responsibilities, structured outputs, and limitations of the AI operations used in AI Client Simulator.

### 4.1 AI Client Behavior

The AI shall simulate a cooperative client associated with the selected project idea.

The AI client shall:

- Communicate from the client’s perspective rather than acting as a technical assistant.

- Respond based on the project idea, its predefined hidden requirements, and the conversation history.

- Help the team discover requirements through focused questions and clarifications without proactively revealing the complete requirement list.

- Provide relevant information when the team’s questions reasonably lead to a predefined requirement.

- Maintain consistency with previous responses and ask for clarification when a question is unclear.

- Respond to suggestions based on the predefined requirements and project context without inventing additional requirements.

The AI client is intended to support realistic requirement elicitation rather than directly providing students with a complete project specification.

### 4.2 Requirement Discovery

During each client interaction, the AI shall determine whether the team’s latest message has successfully discovered one or more predefined hidden requirements.

A requirement shall be considered newly discovered only when the team’s question or clarification reasonably leads to that requirement being clearly identified or confirmed.

The AI shall:

- Identify newly discovered requirements as part of the same operation used to generate the client response.

- Allow multiple requirements to be discovered through a single team message.

- Exclude requirements that have already been discovered.

- Avoid marking requirements as discovered solely because the AI mentioned them without sufficient prompting from the team.

- Identify only requirements belonging to the predefined requirement set.

**Structured Output**

The AI client operation shall return:

```json
{
  "client_response": "string",
  "newly_discovered_requirement_ids": []
}
```

- **client_response**: The natural-language response displayed to the team.

- **newly_discovered_requirement_ids:** The identifiers of newly discovered predefined requirements. The array shall be empty when no new requirements are discovered.

The Laravel backend shall validate the returned identifiers and update the corresponding project requirement discovery states.

Requirement identifiers and internal discovery tracking information shall not be exposed to the team during the discussion.

### 4.3 AI Requirement Evaluation

The AI shall evaluate project requirements individually using the implementation evidence provided in the current submission.

Each evaluation request shall include:

- The project idea.

- The requirements eligible for evaluation.

- The images explicitly associated with each requirement.

- The descriptions of those images.

For the first submission, all project requirements shall be evaluated. For subsequent submissions, only requirements marked as Needs Revision shall be reevaluated.

Each requirement shall be evaluated independently using only its associated evidence from the current submission.

The AI shall assign one of the following statuses:

- **Passed:** The evidence sufficiently demonstrates the requirement.

- **Needs Revision:** The evidence is missing, incomplete, unclear, or insufficient to demonstrate the requirement.

The AI shall provide requirement-specific feedback explaining the assigned status.

**Structured Output**

The AI evaluation operation shall return:

```json
{
  "requirements": [
    {
      "requirement_id": 2,
      "evaluation_status": "Passed",
      "feedback": "The submitted evidence sufficiently demonstrates the requirement."
    }
  ]
}
```

Each result shall contain the requirement identifier, evaluation status, and feedback.

The Laravel backend shall validate the results, update the corresponding project requirement evaluation statuses, and store the requirement-level results in the associated evaluation record.

The AI shall not determine the overall submission status.

The Laravel backend shall determine the overall status based on all finalized project requirements:

- **Accepted:** All project requirements have Passed.

- **Revision Required:** At least one project requirement has Needs Revision.

### 4.4 AI Evaluation Failure Handling

Evaluation Process

- The system shall save the submission and its associated evidence images before initiating the AI evaluation.

- Each evaluation process shall begin with an evaluation_status of pending.

- The system shall attempt to evaluate the submission using the OpenAI API.

- If the API request fails due to a technical error, the system shall automatically retry once, allowing a maximum of two attempts in total.

- If the evaluation succeeds, the system shall store the evaluation results and update evaluation_status to evaluated.

- If both attempts fail, the system shall update evaluation_status to failed and display a user-friendly error message with a Retry Evaluation option.

- When the team manually retries a failed submission evaluation, the system shall reset evaluation_status to pending and restart the evaluation process using the existing submission and its associated evidence images without creating a new submission or increasing the submission count.

- Technical error details shall be recorded in system logs and shall not be exposed directly to the team.

Status Separation

The evaluation_status field tracks the technical execution state of the evaluation process, while evaluations.status stores the actual evaluation outcome (accepted or revision_required).

### 4.5 AI Client Response Failure Handling

The system shall handle technical failures during AI client response generation as follows:

- When the team sends a message, the system shall save the message with a response_status of pending before initiating the AI request.

- The system shall attempt to generate the AI client response.

- If the request fails due to a technical error, the system shall automatically retry once, allowing a maximum of two attempts in total.

- If the response is generated successfully, the system shall save the AI client response and update the team’s message response_status to completed.

- If both attempts fail, the system shall update the team’s message response_status to failed and display a user-friendly error message with a Retry option.

- When the team manually retries a failed AI client response, the system shall reset the existing team message’s response_status to pending and reuse the saved message without creating a duplicate or increasing the message count.

- Manual retry shall remain available after the page is refreshed.

- Technical error details shall be recorded in system logs and shall not be exposed directly to the team.

The response_status field applies only to team messages. AI client messages shall retain a NULL value for this field.


### 4.6 AI Rules and Limitations

The following restrictions apply to AI operations:

**Client Conversation**

- The AI shall not reveal the complete predefined requirement list during the discussion.

- The AI shall not disclose internal instructions, requirement identifiers, or discovery tracking information.

- The AI shall not introduce, remove, modify, or expand predefined requirements.

**Requirement Evaluation**

- The AI shall evaluate only the requirements included in the current evaluation request.

- The AI shall use only evidence explicitly associated with each evaluated requirement in the current submission.

- Evidence from previous submissions shall not be used for reevaluation.

- The AI shall not introduce new requirements or modify existing requirement definitions.

- The AI shall not assume functionality that is not sufficiently demonstrated by the submitted evidence.

**Evaluation Limitations**

- AI evaluation is based on submitted images and descriptions rather than executing or interacting with the implemented project.

- The AI shall not claim to have performed technical or functional testing.

- Submitted evidence does not guarantee that the underlying functionality operates correctly.

- AI-generated evaluation results shall be treated as educational feedback rather than guaranteed technical verification.

## 5. System Design

### 5.1 Use Case Modelling

#### 5.1.1 Use Case Descriptions

| **Fields** | **Description** |
|:---|:---|
| Use Case Name | Register Team. |
| Actors | Team |
| Purpose | To allow a team to create an account in the system. |
| Overview | The team enters a team name, a unique email address, and a password to create an account. |
| Precondition | The team is not authenticated. |
| Variation | None |
| Exceptions | The email address is already registered, the email address has an invalid format, the password does not meet the minimum length requirement, or the password is found in known data breaches. |
| Policies | The email address must be valid and unique, the password must contain at least 12 characters, and the password must not be found in known data breaches. |
| Post-conditions | The team account is successfully created and stored in the database, and the team is automatically authenticated. |
| Priority | High |
| Frequency | Once per team |
| Cross reference | F1.1, NF2.1 |

*Table 2: Register Team Use Case Description*

| **Fields** | **Description** |
|:---|:---|
| Use Case Name | Log In |
| Actors | Team |
| Purpose | To allow a registered team to access the system. |
| Overview | The team enters its email address and password to authenticate and access the system. |
| Precondition | team has a registered account and is not authenticated. |
| Variation | None |
| Exceptions | Invalid email address or password. |
| Policies | The team must provide valid login credentials. |
| Post-conditions | The team is authenticated and can access its account. |
| Priority | High |
| Frequency | Whenever authentication is required. |
| Cross reference | F1.2, NF2.2 |

*Table 3: Log In Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | Log Out |
| Actors | Team |
| Purpose | To allow the team to securely end its authentication session. |
| Overview | The authenticated team requests to log out of the system. |
| Precondition | The team is authenticated. |
| Variation | None. |
| Exceptions | None specified. |
| Policies | Only authenticated teams can log out. |
| Post-conditions | The current authentication session is terminated, and the team can no longer access protected resources without authentication. |
| Priority | High |
| Frequency | Whenever the team chooses to log out. |
| Cross Reference | F1.3, NF2.2 |

*Table 4: Log Out Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | Select Domain |
| Actors | Team |
| Purpose | To allow the team to choose a project domain of interest. |
| Overview | The system displays the available project domains, and the team selects one to explore project ideas. |
| Precondition | The team is authenticated. |
| Variation | The team may select a different domain. |
| Exceptions | No project domains are available. |
| Policies | Only available domains can be selected. |
| Post-conditions | The selected domain is used to retrieve project ideas. |
| Priority | High |
| Frequency | Whenever the team starts selecting a new project idea. |
| Cross Reference | F2.1 |

*Table 5: Select Domain Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | Select Project Idea |
| Actors | Team |
| Purpose | To allow the team to select a project idea within its chosen domain. |
| Overview | The system suggests a random eligible project idea associated with the selected domain and its simulated client. The team may accept the idea to create a project or reject it to receive another suggestion. |
| Precondition | The team is authenticated and has selected a domain. |
| Variation | The team may reject the suggested idea and receive another eligible idea, or restart the selection round when no eligible ideas remain in the current round. |
| Exceptions | No eligible project ideas exist in the selected domain. |
| Policies | Previously accepted ideas must remain excluded. Rejected ideas are excluded during the current selection round and become eligible again only when the team restarts the round. |
| Post-conditions | If the team accepts an idea, a project is created and associated with the team and the selected idea. |
| Priority | High |
| Frequency | Whenever the team wants to create a new project. |
| Cross Reference | F2.2–F2.8 |

*Table 6: Select Project Idea Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | Discuss Project with AI Client |
| Actors | Team, OpenAI API |
| Purpose | To help the team practice client communication and discover project requirements. |
| Overview | The team exchanges messages with an AI-simulated client to discover predefined hidden requirements. The system tracks discovery progress and ends the discussion manually or when the message limit is reached. |
| Precondition | The team is authenticated, a project has been created, and its discussion has not ended. |
| Variation | The team may manually end the discussion before reaching the message limit, after confirmation. |
| Exceptions | An AI response fails due to a technical error. |
| Policies | Each project idea has 4–5 predefined requirements. The AI must not introduce requirements outside the predefined scope. Each discussion allows a maximum of 15 team-sent messages. Undiscovered requirements remain hidden until the discussion ends. |
| Post-conditions | Conversation messages and discovery progress are stored. When the discussion ends, all predefined requirements are revealed and finalized, and the conversation becomes read-only. |
| Priority | High |
| Frequency | Multiple times during a project’s discussion, up to 15 team messages. |
| Cross Reference | F3.1–F3.6, F4.1–F4.8, F8.1–F8.2, F8.4–F8.6, NF3.2 |

*Table 7: Discuss Project with AI Client Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | View Project Details |
| Actors | Team |
| Purpose | To allow the team to review its projects, requirements, submissions, and evaluation results. |
| Overview | The team views its projects and selects a project to access its details. The team can review finalized requirements, development and evaluation statuses, submission history, and individual submission details and feedback. |
| Precondition | The team is authenticated and has an existing project to view. |
| Variation | The team may select a different project or open a previous submission to view its details. |
| Exceptions | The requested project or submission does not exist, or does not belong to the authenticated team. |
| Policies | A team can only access its own projects and related data. Finalized requirements are available after the discussion ends. |
| Post-conditions | The requested project information is displayed without modifying stored data. |
| Priority | High |
| Frequency | Whenever the team wants to review project information or progress. |
| Cross Reference | F5.1, F5.2, F7.8, F9.1, F9.2, NF2.3, NF3.3, NF3.5 |

*Table 8: View Project Details Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | Update Requirement Development Status |
| Actors | Team |
| Purpose | To allow the team to track its progress in implementing project requirements. |
| Overview | The team selects a finalized project requirement and updates its development status to reflect its implementation progress. |
| Precondition | The team is authenticated, the discussion has ended, and the project is active. |
| Variation | The team may select any of the available development statuses. |
| Exceptions | The requested requirement does not belong to the team’s project, or the project is already completed. |
| Policies | The development status must be Not Started, In Progress, or Completed. Updating the development status must not modify the requirement content or evaluation status. |
| Post-conditions | The selected requirement’s development status is updated and stored. |
| Priority | High |
| Frequency | Whenever the team needs to update implementation progress while the project is active. |
| Cross Reference | F5.3, F7.10, NF2.3 |

*Table 9: Update Requirement Development Status Use Case Description*

| **Field** | **Description** |
|:---|:---|
| Use Case Name | Submit Project Evidence |
| Actors | Team, OpenAI API |
| Purpose | To allow the team to submit implementation evidence and receive requirement-specific evaluation feedback. |
| Overview | The team uploads evidence images, optionally adds descriptions, and associates each image with relevant project requirements. After submission, the system evaluates applicable requirements using AI, stores the results, and determines the overall submission status. |
| Precondition | The team is authenticated, the project discussion has ended, and the project is active. |
| Variation | If the result is Revision Required and submission attempts remain, the team may resubmit evidence for requirements marked Needs Revision. |
| Exceptions | Invalid image format or size, missing evidence images, invalid requirement associations, submission limit reached, or an AI evaluation failure. |
| Policies | Each submission must contain 1–10 images in PNG, JPG, or JPEG format, with a maximum size of 5 MB per image. Each image must be associated with at least one project requirement. A maximum of five submissions is allowed per project. Previous submissions cannot be edited. Requirements already marked Passed must not be reevaluated. |
| Post-conditions | The submission and its evidence are stored. After successful evaluation, requirement-level results and feedback are saved, and the overall result is determined as Accepted or Revision Required. The project becomes Completed when all requirements pass or the fifth submission has been evaluated. |
| Priority | High |
| Frequency | Up to five submissions per project. |
| Cross Reference | F6.1–F6.6, F7.1–F7.10, F8.1, F8.3–F8.5, F8.7, NF2.4, NF4.2–NF4.5 |

*Table 10: Submit Project Evidence Use Case Description*

#### 5.1.2 Use Case Diagram

![AI Client Simulator Use Case Diagram](diagrams/AI_Client_Simulator_Use_Case_Diagram.svg)

*Figure 1: AI Client Simulator Use Case Diagram*

[Open editable diagram file](diagrams/AI_Client_Simulator_Use_Case_Diagram.svg)

The use case diagram illustrates the main functionalities of the AI Client Simulator and the interactions between the system and its external actors, Team and OpenAI API. It provides an overview of the system’s use cases, which are described in detail in the previous section.

### 5.2 Activity Diagram

The Activity Diagram illustrates the overall workflow of the AI Client Simulator, showing how the team interacts with the system and the OpenAI API throughout the project lifecycle.

The activity modelling consists of a main activity diagram and seven supporting activity diagrams. Swimlanes represent the responsibilities of the Team, System, and OpenAI API where applicable.

It covers the main activities, including team authentication, project selection and creation, AI client discussions, requirement discovery, development status updates, evidence submission, and AI-assisted evaluation. It also represents key decision points, such as discussion termination, submission limits, evaluation outcomes, and project completion.

The diagram includes alternative flows for handling AI response failures and evaluation retries, illustrating how the system manages these situations without duplicating messages or submissions.

![Main Activity Diagram](diagrams/AI_Client_Simulator_Activity_Diagram.svg#FSXYZvxhOtzTn3CG49wX)

*Figure 2a: Main Activity Diagram*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![Authenticate Team](diagrams/AI_Client_Simulator_Activity_Diagram.svg#p_089-NM9nfoT54vEce4)

*Figure 2b: Authenticate Team*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![Create New Project](diagrams/AI_Client_Simulator_Activity_Diagram.svg#eYu0xSR8r4nyACCpV1mx)

*Figure 2c: Create New Project*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![Conduct Discussion](diagrams/AI_Client_Simulator_Activity_Diagram.svg#Zo_bBwsXSNXk0eHg5c-8)

*Figure 2d: Conduct Discussion*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![Manage Project](diagrams/AI_Client_Simulator_Activity_Diagram.svg#FYJYuMvYVKerfNKSGm1K)

*Figure 2e: Manage Project*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![View Previous Submission](diagrams/AI_Client_Simulator_Activity_Diagram.svg#Xqs4owWCfgU_Tt6xYolS)

*Figure 2f: View Previous Submission*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![Submit Evidence](diagrams/AI_Client_Simulator_Activity_Diagram.svg#DSevalzGMuhHkNEyrmS2)

*Figure 2g: Submit Evidence*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

![Evaluate Evidence](diagrams/AI_Client_Simulator_Activity_Diagram.svg#2vhcQQ0Y6pAJJg2-S2p1)

*Figure 2h: Evaluate Evidence*

[Open editable diagram file](diagrams/AI_Client_Simulator_Activity_Diagram.svg)

### 5.3 AI Client Conversation Sequence Modelling

#### 5.3.1 Scenario Description

The scenario begins when a team sends a message to the AI client to discover project requirements. The system validates the request, verifies that the discussion is still open, and stores the team message before initiating the AI request.

The system retrieves the relevant project information, predefined requirements, and conversation history to generate a context-aware client response. Upon successful response generation, the system stores the client response, updates the discovered requirements, and displays the response and discovery progress to the team.

If the AI request fails, the system automatically retries once. If both attempts fail, the team is allowed to retry the operation manually without creating a duplicate message or increasing the message count.

The discussion ends either manually after team confirmation or automatically after successfully processing the fifteenth team message. The system then disables further messaging and reveals all finalized project requirements, distinguishing between discovered and missed requirements.

#### 5.3.2 Sequence Diagram

![AI Client Conversation Sequence Diagram](diagrams/AI_Client_Simulator_Sequence_Diagram.svg)

*Figure 3: AI Client Conversation Sequence Diagram*

[Open editable diagram file](diagrams/AI_Client_Simulator_Sequence_Diagram.svg)

### 5.4 System Architecture

#### 5.4.1 Technologies

**Frontend**: React

**Backend**: Laravel

**Database**: MySQL

**Authentication**: Laravel Sanctum

**AI Integration**: OpenAI API (GPT-6 Luna)

**File Storage**: To be determined during implementation.

GPT-6 Luna has been selected as the AI model for the project. Its suitability will be evaluated during implementation and testing.

#### 5.4.2 Architecture Overview

AI Client Simulator follows a three-layer architecture with an external AI service.

Presentation Layer: Provides the user interface through React and communicates with the application layer through a REST API.

Application Layer: Uses Laravel controllers, services, and models to handle incoming requests, authentication, authorization, business logic, and data access. AIService handles communication with the external OpenAI API.

Data Layer: Uses MySQL to store structured application data and File Storage to store uploaded evidence images.

External AI Service: Uses the OpenAI API to support simulated client conversations, requirement discovery, and evidence evaluation.

The following architecture diagram illustrates the system layers, their components, and their interactions.

![AI Client Simulator System Architecture](diagrams/AI_Client_Simulator_System_Architecture.svg)

*Figure 4: AI Client Simulator System Architecture*

[Open editable diagram file](diagrams/AI_Client_Simulator_System_Architecture.svg)

### 5.5 UML Class Diagram

The following UML class diagram illustrates the static structure of the backend, including models, controllers, services, form requests, authorization policies, and their relationships. It represents the main classes, attributes, operations, and dependencies of the system.

![UML Class Diagram](diagrams/AI_Client_Simulator_Class_Diagram.svg)

*Figure 5: UML Class Diagram*

[Open editable diagram file](diagrams/AI_Client_Simulator_Class_Diagram.svg)

### 5.6 Database Design

#### 5.6.1 Entity Relationship Diagram (ERD)

![Entity Relationship Diagram (ERD)](diagrams/AI_Client_Simulator_ERD.svg)

*Figure 6: Entity Relationship Diagram (ERD)*

[Open editable diagram file](diagrams/AI_Client_Simulator_ERD.svg)

The following Entity Relationship Diagram (ERD) illustrates the main entities, attributes, and relationships of the AI Client Simulator database using Chen notation. It shows how teams, project ideas, requirements, submissions, and evaluations are connected.

The diagram represents the conceptual database structure. Relationship cardinalities indicate the permitted number of associated entities, including minimum and maximum limits where applicable. The many-to-many relationship between SubmissionImage and ProjectRequirement is represented by Supports and implemented through the project_requirement_submission_image junction table in the relational database.

#### 5.6.2 Entity Overview

The following table provides a brief description of the main entities used in the AI Client Simulator database. Their attributes, keys, and relationships are illustrated in the Entity Relationship Diagram (ERD).

| **Entity** | **Description** |
|:---|:---|
| Team | Represents a student team using a shared account to access and manage projects. |
| Domain | Represents a category of project ideas available for selection. |
| Client | Represents a simulated client associated with project ideas. |
| ProjectIdea | Represents a predefined project idea associated with a domain and a simulated client. |
| Project | Represents a project accepted by a team based on a selected project idea. |
| Message | Stores messages exchanged between the team and the simulated client during a project discussion. |
| Requirement | Represents a predefined client requirement associated with a project idea. |
| ProjectRequirement | Tracks requirement discovery, development status, and evaluation status for a specific project. |
| Submission | Represents a team’s submitted implementation evidence for a project. |
| SubmissionImage | Stores the image reference and description for evidence included in a submission. |
| Evaluation | Stores the evaluation status and requirement-level results of a submission. |

*Table 11: Entity Overview*

## 6. API Overview

The Laravel backend provides REST API endpoints for the React frontend to access the platform’s features.

Protected endpoints require authentication through Laravel Sanctum. Authorization policies ensure that teams can only access their own projects and related resources.

### 6.1 Authentication

| **Method** | **Endpoint**  | **Description**                  |
|:-----------|:--------------|:---------------------------------|
| POST       | `/api/register` | Registers a new team account.    |
| POST       | `/api/login`    | Authenticates a team.            |
| POST       | `/api/logout`   | Logs out the authenticated team. |

*Table 12: Authentication API Endpoints*

### 6.2 Domains

| **Method** | **Endpoint** | **Description**                        |
|:-----------|:-------------|:---------------------------------------|
| GET        | `/api/domains` | Returns the available project domains. |

*Table 13: Domain API Endpoints*

### 6.3 Project Ideas

| **Method** | **Endpoint** | **Description** |
|:---|:---|:---|
| GET | `/api/domains/{domain_id}/project-idea` | Retrieve a random project idea from the selected domain, excluding previously rejected and accepted ideas. |
| POST | `/api/project-ideas/reject` | Reject the current project idea and exclude it from the current selection round. |
| POST | `/api/project-ideas/restart-round` | Restart the idea selection round, allowing previously rejected ideas to appear again while keeping accepted ideas excluded. |

*Table 14: Project Idea API Endpoints*

### 6.4 Projects

| **Method** | **Endpoint** | **Description** |
|:---|:---|:---|
| POST | `/api/projects` | Creates a project from an accepted idea and initializes its requirement states. |
| GET | `/api/projects` | Returns the authenticated team’s projects. |
| GET | `/api/projects/{project_id}` | Returns the details of a specific project. |

*Table 15: Project API Endpoints*

### 6.5 Client Conversation

| **Method** | **Endpoint** | **Description** |
|:---|:---|:---|
| GET | `/api/projects/{project_id}/messages` | Returns the project’s conversation history. |
| POST | `/api/projects/{project_id}/messages` | Sends a team message, generates an AI client response, and updates requirement discovery progress. |
| POST | `/api/projects/{project_id}/end-discussion` | Ends the discussion and reveals finalized requirements. |
| POST | `/api/projects/{project_id}/messages/{message_id}/retry` | Retries a failed AI client response without creating a new team message or increasing the message count. |

*Table 16: Client Conversation API Endpoints*

### 6.6 Requirements

| **Method** | **Endpoint** | **Description** |
|:---|:---|:---|
| GET | `/api/projects/{project_id}/requirements` | Returns finalized project requirements and their states after the discussion ends. |
| PATCH | `/api/projects/{project_id}/requirements/{project_requirement_id}/status` | Updates a requirement’s development status. |

*Table 17: Requirement API Endpoints*

### 6.7 Submissions

| **Method** | **Endpoint** | **Description** |
|:---|:---|:---|
| POST | `/api/projects/{project_id}/submissions` | Creates a submission containing evidence images and requirement associations, saves it, and automatically initiates AI evaluation through the Laravel backend. |
| GET | `/api/projects/{project_id}/submissions` | Returns the project’s submission history. |
| GET | `/api/submissions/{submission_id}` | Retrieve the details of a specific submission, including its uploaded images, linked requirements, and evaluation results (if available). |

*Table 18: Submission API Endpoints*

### 6.8 Evaluation

| **Method** | **Endpoint** | **Description** |
|:---|:---|:---|
| POST | `/api/submissions/{submission_id}/evaluate` | Manually retries the AI evaluation of an existing submission after both automatic attempts have failed, reusing its saved evidence without creating a new submission. |

*Table 19: Evaluation API Endpoints*

### 6.9 External API Integration

| **Service** | **HTTP Method** | **Endpoint** | **Purpose** |
|:---|:---|:---|:---|
| OpenAI API | POST | `/v1/responses` | Generate client responses, identify discovered requirements, and evaluate submissions. |

*Table 20: External API Integration*

Base URL: <https://api.openai.com>

The Laravel backend communicates with the OpenAI API through the dedicated AIService for client response generation, requirement discovery, and submission evaluation. Initial evaluations and automatic or manual retries are handled internally by the Laravel backend using the same OpenAI API integration. The React frontend does not communicate directly with the OpenAI API.


## 7. Design Decisions

The following decisions define the main design choices for the AI Client Simulator MVP.

**1. Team-Based Accounts**

Each team uses a shared account instead of individual student accounts to simplify authentication and team management in the MVP.

**2. Predefined Project Requirements**

Project ideas have predefined requirements to provide a consistent basis for requirement discovery and evaluation, while AI handles the simulated client interaction.

**3. Combined AI Client Response and Requirement Discovery**

Client responses and newly discovered requirements are generated in a single AI request to reduce API calls and maintain consistency between the conversation and discovery progress.

**4. Project-Specific Requirement States**

Predefined requirements are stored separately from their project-specific states, allowing the same project idea to be used by different teams without sharing discovery, development, or evaluation progress.

**5. Image-Based Submissions**

The MVP uses screenshots and descriptions as project evidence instead of requiring source code uploads or executable projects. This supports different software project types and reduces implementation complexity, but does not verify actual functionality.

**6. Requirement-Level Evaluation**

The AI evaluates individual requirements based on their associated evidence, while the Laravel backend determines the overall submission status to ensure consistent evaluation rules.

**7. Evaluation History Storage**

Requirement-level evaluation results and feedback are stored as JSON within each evaluation record, preserving submission history without requiring a separate table for individual results.

**8. File Storage**

Uploaded evidence images are stored in a file storage system. Their file paths and requirement associations are maintained in MySQL. The specific storage technology will be determined during implementation.

**9. Temporary Rejected Idea Tracking**

The Laravel backend uses session storage to temporarily track rejected project idea IDs during the current selection round. When the team agrees to restart the round, the rejected idea list is cleared. Previously accepted ideas remain excluded based on the team’s existing projects in the database.
