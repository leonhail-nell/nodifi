import { KeyValue, LayoutGrid, LayoutGridItem } from '@/components';
import { NodifiEnumKindsBusiness } from '@/types/enums';
import { formatAbn, formatAcn } from '@/utils';
import { Edit, Shuffle } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

export interface PrimaryEntitySummaryProps {
  openModal: () => void;
  activeBorrower?: App.ApplicationForms.Data.Responses.BusinessData | null;
}

export const PrimaryEntitySummary = ({ openModal, activeBorrower }: PrimaryEntitySummaryProps) => {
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
          <Link to={`primary-entity/create`}>
            <Button variant={'contained'} data-testid={'page-borrower-button-set'}>
              Set Primary Entity
            </Button>
          </Link>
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
          <LayoutGridItem xs={12}>
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography data-testid={'primary-borrower-business-name'} variant={'body2'}>
                {activeBorrower.legalEntityName}
              </Typography>

              <Link to={`primary-entity/${activeBorrower.id}/edit`} data-testid={'page-borrower-button-edit'}>
                <Button key={'Borrower'} variant={'text'} color={'info'} startIcon={<Edit fontSize={'small'} />}>
                  Edit
                </Button>
              </Link>
            </Stack>
          </LayoutGridItem>

          <LayoutGridItem xs={12} sm={6} md={3}>
            <KeyValue keyText={'Entity Type'} valueText={activeBorrower.entityType?.name} />
          </LayoutGridItem>

          <LayoutGridItem xs={6} sm={3}>
            <KeyValue keyText={'ABN'} valueText={formatAbn(activeBorrower.abn)} />
          </LayoutGridItem>

          <LayoutGridItem xs={6} sm={3}>
            {activeBorrower.entityType?.id === NodifiEnumKindsBusiness.Company && (
              <KeyValue keyText={'ACN'} valueText={formatAcn(activeBorrower.acn)} />
            )}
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
