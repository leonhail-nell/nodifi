import { CommercialEntitySchemaType, KeyValue, LayoutGrid, LayoutGridItem } from '@/components';
import { Edit, Shuffle } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export interface PrimaryBorrowerSummaryProps {
  openModal: () => void;
  activeBorrower: Omit<CommercialEntitySchemaType, 'spvPurpose' | 'selectExisting'>;
}

export const PrimaryBorrowerSummary = ({ openModal, activeBorrower }: PrimaryBorrowerSummaryProps) => {
  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
        <Typography variant={'h4'}>Primary Borrower</Typography>

        {!activeBorrower.id && (
          <Link to={`primary-borrower/create`}>
            <Button variant={'contained'} data-testid={'page-borrower-button-set'}>
              Set Primary Borrower
            </Button>
          </Link>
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

              <Link to={`primary-borrower/${activeBorrower.id}/edit`} data-testid={'page-borrower-button-edit'}>
                <Button key={'Borrower'} variant={'text'} color={'info'} startIcon={<Edit fontSize={'small'} />}>
                  Edit
                </Button>
              </Link>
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
