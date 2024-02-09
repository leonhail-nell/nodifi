import { KeyValue } from '@/components';
import { Edit, Shuffle } from '@mui/icons-material';
import { Button, Grid, Stack, Typography } from '@mui/material';
import { useNavigate, useParams } from 'react-router-dom';

export interface PrimaryBorrowerProps {
  activeBorrower?: App.Data.Applications.BusinessData;
}

export const PrimaryBorrowerSummary = ({ activeBorrower }: PrimaryBorrowerProps) => {
  const { application } = useParams();
  const navigate = useNavigate();

  return (
    <>
      <Stack direction="row" justifyContent="space-between" alignItems="center" mb={2}>
        <Typography variant="h4">Primary Borrower</Typography>

        {!activeBorrower && (
          <Button
            data-testid="page-borrower-button-set"
            variant="contained"
            color="primary"
            onClick={() => navigate(`/enquiry/${application}/primary-borrower/create`)}
          >
            Set Primary Borrower
          </Button>
        )}

        {activeBorrower && (
          <Button
            data-testid="page-borrower-button-change"
            variant="text"
            color="info"
            startIcon={<Shuffle fontSize="small" />}
            onClick={() => navigate(`/enquiry/${application}/primary-borrower/change`)}
          >
            Change
          </Button>
        )}
      </Stack>

      {activeBorrower && (
        <Grid
          container
          rowGap={1}
          padding={2}
          sx={(theme) => ({
            bgcolor: theme.palette.grey['100'],
            borderRadius: 1,
          })}
        >
          <Grid item xs={12}>
            <Stack direction="row" justifyContent="space-between" alignItems="center">
              <Typography variant="body2">{activeBorrower.registeredBusinessName}</Typography>

              <Button
                key="Borrower"
                data-testid="page-borrower-button-edit"
                variant="text"
                color="info"
                startIcon={<Edit fontSize="small" />}
                onClick={() => navigate(`/enquiry/${application}/primary-borrower/edit`)}
              >
                Edit
              </Button>
            </Stack>
          </Grid>
          <Grid item xs={12} sm={6} md={3}>
            <KeyValue keyText={'Entity Type'} valueText={activeBorrower.kind?.name} />
          </Grid>

          <Grid item xs={6} sm={3}>
            <KeyValue keyText={'ABN'} valueText={activeBorrower.abnNumber} />
          </Grid>

          <Grid item xs={6} sm={3}>
            <KeyValue keyText={'ACN'} valueText={activeBorrower.acnNumber} />
          </Grid>

          <Grid item xs={12} md={3}>
            <KeyValue keyText={'Industry'} valueText={activeBorrower.natureOfBusiness} />
          </Grid>

          <Grid item xs={12} md={6}>
            <KeyValue keyText={'Business Name'} valueText={activeBorrower.registeredBusinessName} />
          </Grid>

          <Grid item xs={12} md={6}>
            <KeyValue keyText={'Website'} valueText={activeBorrower.id} />
          </Grid>

          <Grid item xs={12}>
            <KeyValue keyText={'Primary Business Location'} valueText={activeBorrower.address} />
          </Grid>
        </Grid>
      )}
    </>
  );
};
