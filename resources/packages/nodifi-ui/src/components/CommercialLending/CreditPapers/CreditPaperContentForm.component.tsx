import { useMemo } from 'react';
import { BrokerContactDetailsForm } from '../../Applications/CreditPaperContentSections/BrokerContactDetailsForm.component';
import { BusinessDetailsForm } from '../../Applications/CreditPaperContentSections/BusinessDetailsForm.component';
import { BusinessStructureTreeForm } from '../../Applications/CreditPaperContentSections/BusinessStructureTreeForm.component';
import { ClientOverviewForm } from '../../Applications/CreditPaperContentSections/ClientOverviewForm.component';
import { ConsolidatedGroupForm } from '../../Applications/CreditPaperContentSections/ConsolidatedGroupForm.component';
import { CoverPageForm } from '../../Applications/CreditPaperContentSections/CoverPageForm.component';
import { CreditPaperNameForm } from '../../Applications/CreditPaperContentSections/CreditPaperNameForm.component';
import { FeasibilityForm } from '../../Applications/CreditPaperContentSections/FeasibilityForm.component';
import { FormulasForm } from '../../Applications/CreditPaperContentSections/FormulasForm.component';
import { PeopleDetailsForm } from '../../Applications/CreditPaperContentSections/PeopleDetailsForm.component';
import { ProposedScenarioForm } from '../../Applications/CreditPaperContentSections/ProposedScenarioForm.component';
import { PurposeForm } from '../../Applications/CreditPaperContentSections/PurposeForm.component';
import { TableOfContentsForm } from '../../Applications/CreditPaperContentSections/TableOfContentsForm.component';

interface CreditPaperContentFormProps {
  roleTreeData?: App.ApplicationForms.RoleTree.Data.Responses.RoleTreeData;
  themeData?: App.AccountSettings.Theme.Data.Responses.ThemeData;
  creditPaperData?: App.ApplicationForms.CreditPapers.Data.Responses.CreditPaperData;
}

export const CreditPaperContentForm = ({ roleTreeData, themeData, creditPaperData }: CreditPaperContentFormProps) => {
  const showFeasibilitySection = useMemo(
    () =>
      (creditPaperData?.feasibility?.businesses.length ?? 0) > 0 ||
      (creditPaperData?.feasibility?.people.length ?? 0) > 0,
    [creditPaperData]
  );

  return (
    <>
      <CreditPaperNameForm />
      <CoverPageForm
        defaults={{
          title: 'Finance Submission',
          subtitle: `Prepared for ${roleTreeData?.structures[0]?.entity.name}`,
          documentColour: themeData?.primaryColour || '#000000',
        }}
      />
      <TableOfContentsForm />
      <BrokerContactDetailsForm brokerContactDetails={creditPaperData?.brokerContactDetails} />
      <PurposeForm />
      <ClientOverviewForm />
      {roleTreeData?.hasConsolidatedGroup && <ConsolidatedGroupForm />}
      <BusinessStructureTreeForm isPrimaryBorrowerBusiness={creditPaperData?.isPrimaryBorrowerBusiness} />
      <ProposedScenarioForm />
      <BusinessDetailsForm isPrimaryBorrowerBusiness={creditPaperData?.isPrimaryBorrowerBusiness} />
      {showFeasibilitySection && (
        <FeasibilityForm isPrimaryBorrowerBusiness={creditPaperData?.isPrimaryBorrowerBusiness} />
      )}
      <PeopleDetailsForm />
      <FormulasForm />
    </>
  );
};
