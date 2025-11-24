import Edit from '@mui/icons-material/Edit';
import Shuffle from '@mui/icons-material/Shuffle';
import { Button, Stack, Typography } from '@mui/material';
import { ApplicationFormsEnquiryEnumsCommercialEntityType } from '@nodifi/types';
import { formatAbn, formatAcn } from '@nodifi/utils';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { KeyValue } from '../../../common/KeyValue.component';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../../common/LayoutGrid/LayoutGridItem';

interface PrimaryEntitySummaryProps {
  openModal: () => void;
  activeBorrower?: App.ApplicationForms.Enquiry.Data.Responses.PrimaryBorrowerData | null;
}

export const PrimaryEntitySummary = ({ openModal, activeBorrower }: PrimaryEntitySummaryProps) => {
  const navigate = useNavigate();
  const handleSetPrimaryEntity = useCallback(() => navigate('primary-entity/create'), [navigate]);
  const handleEditPrimaryEntity = useCallback(
    (primaryEntityId: string) => navigate(`primary-entity/${primaryEntityId}/edit`),
    [navigate]
  );

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Primary Entity</Typography>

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
          <Button variant={'contained'} data-testid={'page-borrower-button-set'} onClick={handleSetPrimaryEntity}>
            Set Primary Entity
          </Button>
        )}
      </Stack>

      {activeBorrower && (
        <LayoutGrid
          container
          rowGap={1}
          padding={2}
          sx={(theme) => ({
            bgcolor: theme.palette.grey['100'],
            borderRadius: 1,
          })}
          breakPoints={{ xs: 12, md: 6 }}
        >
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography data-testid={'primary-borrower-business-name'} variant={'body2'}>
                {activeBorrower.name}
              </Typography>

              <Button
                key={'Borrower'}
                variant={'text'}
                data-testid={'page-borrower-button-edit'}
                color={'info'}
                startIcon={<Edit fontSize={'small'} />}
                onClick={() => handleEditPrimaryEntity(activeBorrower.id)}
              >
                Edit
              </Button>
            </Stack>
          </LayoutGridItem>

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

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <KeyValue
              keyText={'Primary Business Location'}
              valueText={activeBorrower.primaryBusinessLocation?.fullAddress}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </>
  );
};
