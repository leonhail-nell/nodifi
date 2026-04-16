import { Typography } from '@mui/material';
import { NodifiEnumApplicantType } from '@nodifi/types';
import { CrmSummaryPageUnlinkedApplicantExpansion } from '@nodifi/utils/src/storageKeys';
import { useCallback, useMemo, useState } from 'react';
import { Modal } from '../../../constants';
import { useBusiness, useCurrentUser, useModal, usePerson } from '../../../hooks';
import { useLocalStorage } from '../../../hooks/useLocalStorage';
import { ApplicationBusinessLinkDrawerContainer } from '../ApplicationBusinessLinkDrawerContainer.component';
import { ApplicationIndividualLinkDrawerContainer } from '../ApplicationIndividualLinkDrawerContainer.component';
import { ContentSection } from '../ContentSection.component';
import { UnlinkedApplicantList } from './UnlinkedApplicantList.component';

interface UnlinkedApplicantsSectionProps {
  application: string;
  unlinkedApplicants: (App.Crm.Deals.Data.Responses.PersonData | App.Crm.Deals.Data.Responses.BusinessData)[];
}

export const UnlinkedApplicantsSection = ({ application, unlinkedApplicants }: UnlinkedApplicantsSectionProps) => {
  const { isNewCrm } = useCurrentUser();

  const [selectedApplicant, setSelectedApplicant] = useState<{ id: string; isBusiness: boolean } | null>(null);
  const [expanded, setExpanded] = useLocalStorage<boolean>(CrmSummaryPageUnlinkedApplicantExpansion(application), true);

  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(Modal.ApplicationBusinessLinkDrawer);
  const [openIndividualDrawer, closeIndividualDrawer, isIndividualDrawerOpen] = useModal(
    Modal.ApplicationPersonLinkDrawer
  );

  const { data: personData } = usePerson(
    application,
    !selectedApplicant?.isBusiness ? selectedApplicant?.id : undefined
  );
  const { data: businessData } = useBusiness(
    application,
    selectedApplicant?.isBusiness ? selectedApplicant?.id : undefined
  );

  const defaultBusinessSearchValues = useMemo(() => {
    if (!businessData) return undefined;
    return {
      entityName: businessData.legalEntityName ?? undefined,
      abn: businessData.abn ?? undefined,
      acn: businessData.acn ?? undefined,
      entityType: businessData.entityType ?? undefined,
      trustType: businessData.trustType ?? undefined,
    };
  }, [businessData]);

  const defaultIndividualSearchValues = useMemo(() => {
    if (!personData) return undefined;
    return {
      firstName: personData.personalDetails.firstName ?? undefined,
      lastName: personData.personalDetails.lastName ?? undefined,
      phone: personData.personalDetails.phone ?? undefined,
      email: personData.personalDetails.email ?? undefined,
    };
  }, [personData]);

  const handleLinkClick = useCallback(
    (applicant: { id: string; isBusiness: boolean }) => {
      setSelectedApplicant(applicant);
      if (applicant.isBusiness) {
        openBusinessDrawer();
      } else {
        openIndividualDrawer();
      }
    },
    [openBusinessDrawer, openIndividualDrawer]
  );

  const handleBusinessDrawerClose = useCallback(() => {
    closeBusinessDrawer();
    setSelectedApplicant(null);
  }, [closeBusinessDrawer]);

  const handleIndividualDrawerClose = useCallback(() => {
    closeIndividualDrawer();
    setSelectedApplicant(null);
  }, [closeIndividualDrawer]);

  if (!unlinkedApplicants.length) return null;

  return (
    <>
      <ContentSection
        heading={`${unlinkedApplicants.length} Unlinked Applicants`}
        expanded={expanded}
        onExpanded={() => setExpanded(!expanded)}
      >
        <Typography color={'textSecondary'}>
          We recommend linking these applicants to a contact record, this allows you to keep your data organised and
          view all associated applications in one place.
        </Typography>
        {unlinkedApplicants.map((applicant) => {
          const isBusiness = applicant.applicantType === NodifiEnumApplicantType.Business;

          return (
            <UnlinkedApplicantList
              key={applicant.id}
              applicant={applicant}
              isBusiness={isBusiness}
              onLinkClick={() => handleLinkClick({ id: applicant.id, isBusiness })}
            />
          );
        })}
      </ContentSection>
      {isBusinessDrawerOpen && defaultBusinessSearchValues && (
        <ApplicationBusinessLinkDrawerContainer
          open
          onClose={handleBusinessDrawerClose}
          application={application}
          businessId={selectedApplicant?.isBusiness ? selectedApplicant.id : ''}
          defaultSearchValues={defaultBusinessSearchValues}
          canAccessNewCRM={isNewCrm}
        />
      )}
      {isIndividualDrawerOpen && defaultIndividualSearchValues && (
        <ApplicationIndividualLinkDrawerContainer
          open
          onClose={handleIndividualDrawerClose}
          application={application}
          personId={!selectedApplicant?.isBusiness ? (selectedApplicant?.id ?? '') : ''}
          defaultSearchValues={defaultIndividualSearchValues}
          canAccessNewCRM={isNewCrm}
        />
      )}
    </>
  );
};
