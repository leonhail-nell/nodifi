import { CommercialEntitySchemaType, KeyValue, LayoutGrid, LayoutGridItem } from '@/components';
import { Edit, Shuffle } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export interface PrimaryBorrowerSummaryProps {
  openModal: () => void;
  activeBorrower: Omit<CommercialEntitySchemaType, 'spvPurpose' | 'selectExisting'>;
}

export const PrimaryBorrowerSummary = ({ openModal, activeBorrower }: PrimaryBorrowerSummaryProps) => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Primary Borrower</Typography>

        {!activeBorrower.id && (
          <Button
            data-testid={'page-borrower-button-set'}
            variant={'contained'}
            onClick={() => navigate(`/application/${application}/enquiry/primary-borrower/create`)}
          >
            Set Primary Borrower
          </Button>
        )}

        {activeBorrower.id && (
          <Button
            data-testid={'page-borrower-button-change'}
            color={'info'}
            startIcon={<Shuffle fontSize={'small'} />}
            onClick={openModal}
          >
            Change
          </Button>
        )}
      </Stack>

      {activeBorrower.id && (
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
          <LayoutGridItem xs={12}>
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography data-testid={'primary-borrower-business-name'} variant={'body2'}>
                {activeBorrower.legalEntityName}
              </Typography>

              <Button
                key={'Borrower'}
                data-testid={'page-borrower-button-edit'}
                variant={'text'}
                color={'info'}
                startIcon={<Edit fontSize={'small'} />}
                onClick={() =>
                  navigate(`/application/${application}/enquiry/primary-borrower/${activeBorrower.id}/edit`)
                }
              >
                Edit
              </Button>
            </Stack>
          </LayoutGridItem>

          <LayoutGridItem xs={12} sm={6} md={3}>
            <KeyValue keyText={'Entity Type'} valueText={activeBorrower.entityType} />
          </LayoutGridItem>

          <LayoutGridItem xs={6} sm={3}>
            <KeyValue keyText={'ABN'} valueText={activeBorrower.abn} />
          </LayoutGridItem>

          <LayoutGridItem xs={6} sm={3}>
            <KeyValue keyText={'ACN'} valueText={activeBorrower.acn} />
          </LayoutGridItem>

          <LayoutGridItem xs={12} md={3}>
            <KeyValue keyText={'Industry'} valueText={activeBorrower.industry} />
          </LayoutGridItem>

          <KeyValue keyText={'Business Name'} valueText={activeBorrower.businessName} />

          <KeyValue keyText={'Website'} valueText={activeBorrower.website} />

          <LayoutGridItem xs={12}>
            <KeyValue keyText={'Primary Business Location'} valueText={activeBorrower.address?.fullAddress} />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </>
  );
};
