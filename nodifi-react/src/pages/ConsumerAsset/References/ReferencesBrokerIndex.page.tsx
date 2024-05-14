import { ActionsMenu, PageActions, PageContainer, PageContent, PageHeader, PageLoader, PageTitle } from '@/components';
import { GroupedReferenceType } from '@/constants';
import { useReferences } from '@/hooks';
import { TypeOfNodifiEnumValuesRelationship } from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { memo, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

export const ReferencesBrokerIndex = () => {
  const { application } = useParams();
  const {
    data: references,
    isLoading: isReferencesLoading,
    isSuccess: isReferencesSuccess,
    isError: isReferencesError,
  } = useReferences(application);

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'References',
        icon: Add,
        onClick: () => navigate(`/references/${application}/create`),
      },
    ];
  }, [navigate, application]);

  const ReferenceRow = memo((props: { row: App.Data.Applications.ReferenceData }) => {
    const { row } = props;

    const referenceActions = useMemo(() => {
      return [
        {
          title: 'Edit',
          onClick: () => navigate(`/references/${application}/${row.id}/edit`),
        },
        {
          title: 'Delete',
          onClick: () => navigate(`/references/${application}/${row.id}/delete`),
        },
      ];
    }, [row.id]);

    return (
      <TableRow id={`reference-${row.id}`} onClick={() => navigate(`/references/${application}/${row.id}/edit`)}>
        <TableCell scope="row">
          <Typography>{GroupedReferenceType[row.relationship as TypeOfNodifiEnumValuesRelationship]}</Typography>
        </TableCell>
        <TableCell scope="row">
          <Stack>
            <Typography>{row.name}</Typography>
            <Typography variant="small">{row.businessName}</Typography>
          </Stack>
        </TableCell>
        <TableCell scope="row">
          <Typography>{row.address}</Typography>
        </TableCell>
        <TableCell scope="row">
          <Stack>
            <Typography>{row.phone}</Typography>
            <Typography>{row.email}</Typography>
          </Stack>
        </TableCell>
        <TableCell scope="row" size="small">
          <ActionsMenu actions={referenceActions} />
        </TableCell>
      </TableRow>
    );
  });

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle title="References" actions={pageActions} />
      </PageHeader>

      <PageContent>
        <TableContainer sx={{ width: '100%' }}>
          <Table data-testid="references-table">
            <TableHead>
              <TableRow>
                <TableCell size="small">
                  <Typography variant="body2">Reference Type</Typography>
                </TableCell>
                <TableCell size="small">
                  <Typography variant="body2">Contact Name</Typography>
                </TableCell>
                <TableCell size="small">
                  <Typography variant="body2">Address</Typography>
                </TableCell>
                <TableCell size="small">
                  <Typography variant="body2">Contact</Typography>
                </TableCell>
                <TableCell size="small" />
              </TableRow>
            </TableHead>

            <TableBody>
              {isReferencesLoading && <PageLoader isLoading />}

              {isReferencesError && (
                <TableRow>
                  <TableCell scope="row" colSpan={5} align="center">
                    <Typography>Unable to fetch references for this application</Typography>
                  </TableCell>
                </TableRow>
              )}

              {isReferencesSuccess && !references.length && (
                <TableRow>
                  <TableCell scope="row" colSpan={5} align="center">
                    <Typography>No references found.</Typography>
                  </TableCell>
                </TableRow>
              )}

              {isReferencesSuccess &&
                !!references.length &&
                references.map((reference) => <ReferenceRow row={reference} />)}
            </TableBody>
          </Table>
        </TableContainer>
      </PageContent>

      <PageActions
        primaryAction={{ text: 'Next', onClick: () => undefined }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => navigate('../expenses'),
        }}
      />
    </PageContainer>
  );
};
