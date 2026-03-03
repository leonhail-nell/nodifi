import Add from '@mui/icons-material/Add';
import Edit from '@mui/icons-material/Edit';
import Shuffle from '@mui/icons-material/Shuffle';
import { Button, Stack, Typography } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { ApplicationFormsEnquiryEnumsCommercialEntityType, NodifiEnumKindsPart } from '@nodifi/types';
import { formatAbn, formatAcn } from '@nodifi/utils';
import { useMemo } from 'react';
import { Link } from 'react-router-dom';
import { Modal } from '../../../../constants/modal';
import { useCurrentUser } from '../../../../hooks/useCurrentUser';
import { useModal } from '../../../../hooks/useModal';
import { AddBusinessToEntityStructureDrawerContainer } from '../../../Applications/AddBusinessToEntityStructureDrawerContainer.component';
import { AddPersonToEntityStructureDrawerContainer } from '../../../Applications/AddPersonToEntityStructureDrawerContainer.component';
import { KeyValue } from '../../../common/KeyValue.component';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';

interface PrimaryEntitySummaryProps {
  application: string;
  openModal: () => void;
  activeBorrower?: App.ApplicationForms.Data.Responses.BorrowerData | null;
}

export const PrimaryEntitySummary = ({ application, openModal, activeBorrower }: PrimaryEntitySummaryProps) => {
  const { isNewCrm } = useCurrentUser();
  const [openBusinessDrawer, closeBusinessDrawer, isBusinessDrawerOpen] = useModal(
    Modal.AddStructureOrganisationDrawer
  );
  const [openIndividualDrawer, closeIndividualDrawer, isIndividualDrawerOpen] = useModal(
    Modal.AddStructureIndividualDrawer
  );

  const isIndividual = useMemo(
    () =>
      activeBorrower?.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.Individual ||
      activeBorrower?.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.SoleTrader,
    [activeBorrower]
  );

  const editLink = useMemo(() => {
    if (!activeBorrower?.applicantPartId) return;

    if (isIndividual) {
      return paths.applications.application.commercial.discovery.roleTree.structure.node.details.person.href(
        application,
        activeBorrower.applicantPartId,
        activeBorrower.applicantPartId
      );
    }
    return paths.applications.application.commercial.discovery.roleTree.structure.node.details.business.href(
      application,
      activeBorrower.applicantPartId,
      activeBorrower.applicantPartId
    );
  }, [isIndividual, application, activeBorrower?.applicantPartId]);

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Primary Borrower</Typography>

        {activeBorrower ? (
          <Button
            data-testid={'page-borrower-button-change'}
            color={'info'}
            startIcon={<Shuffle fontSize={'small'} />}
            onClick={openModal}
          >
            Change
          </Button>
        ) : (
          <Stack direction={'row'} spacing={1}>
            <Button
              variant={'contained'}
              data-testid={'page-borrower-button-set'}
              startIcon={<Add />}
              onClick={openBusinessDrawer}
            >
              Organisation
            </Button>

            <Button
              variant={'contained'}
              data-testid={'page-borrower-button-set'}
              startIcon={<Add />}
              onClick={openIndividualDrawer}
            >
              Individual
            </Button>
          </Stack>
        )}
      </Stack>

      {activeBorrower && (
        <Stack
          rowGap={1}
          padding={2}
          sx={(theme) => ({
            bgcolor: theme.palette.grey['100'],
            borderRadius: 1,
          })}
        >
          <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
            <Typography data-testid={'primary-borrower-business-name'} variant={'body2'}>
              {activeBorrower.name}
            </Typography>

            <Button
              key={'Borrower'}
              component={Link}
              to={editLink || ''}
              variant={'text'}
              data-testid={'page-borrower-button-edit'}
              color={'info'}
              startIcon={<Edit fontSize={'small'} />}
              disabled={!editLink}
            >
              Edit
            </Button>
          </Stack>

          {isIndividual ? (
            <LayoutGrid container rowGap={1} breakPoints={{ xs: 12, md: 6 }}>
              <KeyValue keyText={'Phone Number'} valueText={activeBorrower.phone} />

              <KeyValue keyText={'Email'} valueText={activeBorrower.email} />

              <KeyValue keyText={'Entity Type'} valueText={activeBorrower.entityType} />

              <KeyValue keyText={'ABN'} valueText={formatAbn(activeBorrower.abn)} />
            </LayoutGrid>
          ) : (
            <LayoutGrid container rowGap={1} breakPoints={{ xs: 12, md: 6 }}>
              <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3 }}>
                <KeyValue keyText={'Entity Type'} valueText={activeBorrower.entityType} />
              </LayoutGridItem>

              <LayoutGridItem breakPoints={{ xs: 6, sm: 3 }}>
                <KeyValue keyText={'ABN'} valueText={formatAbn(activeBorrower.abn)} />
              </LayoutGridItem>

              <LayoutGridItem breakPoints={{ xs: 6, md: 3 }}>
                {activeBorrower.entityType === ApplicationFormsEnquiryEnumsCommercialEntityType.Company && (
                  <KeyValue keyText={'ACN'} valueText={formatAcn(activeBorrower.acn)} />
                )}
              </LayoutGridItem>

              <LayoutGridItem breakPoints={{ xs: 12, md: 3 }}>
                <KeyValue keyText={'Industry'} valueText={activeBorrower.industry} />
              </LayoutGridItem>

              <KeyValue keyText={'Business Name'} valueText={activeBorrower.businessName} />

              <KeyValue keyText={'Website'} valueText={activeBorrower.website} />
            </LayoutGrid>
          )}

          <KeyValue
            keyText={'Primary Business Location'}
            valueText={activeBorrower.primaryBusinessLocation?.fullAddress}
          />
        </Stack>
      )}

      <AddBusinessToEntityStructureDrawerContainer
        open={isBusinessDrawerOpen}
        onClose={closeBusinessDrawer}
        application={application}
        partKindId={NodifiEnumKindsPart.Applicant}
        onSuccess={closeBusinessDrawer}
        canAccessCrm={isNewCrm}
      />

      <AddPersonToEntityStructureDrawerContainer
        open={isIndividualDrawerOpen}
        onClose={closeIndividualDrawer}
        application={application}
        partKindId={NodifiEnumKindsPart.Applicant}
        onSuccess={() => closeIndividualDrawer()}
        canAccessCrm={isNewCrm}
      />
    </>
  );
};
