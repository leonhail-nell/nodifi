import {
  ActionsMenu,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledTableRow,
} from '@/components';
import { GroupedReferenceType } from '@/constants';
import { useDeleteReference, useReferences } from '@/hooks';
import { useNotifications } from '@/providers';
import { Add } from '@mui/icons-material';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { memo, useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

type ReferenceRowProps = {
  row: App.ApplicationForms.References.Data.Responses.ReferenceData;
  onClickEdit: (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => void;
  onClickDelete: (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => void;
};

const ReferenceRow = memo(({ row, onClickEdit, onClickDelete }: ReferenceRowProps) => {
  const referenceActions = useMemo(() => {
    return [
      {
        title: 'Edit',
        onClick: () => onClickEdit(row),
      },
      {
        title: 'Delete',
        onClick: () => onClickDelete(row),
      },
    ];
  }, [onClickDelete, onClickEdit, row]);

  return (
    <StyledTableRow id={`reference-${row.id}`} onClick={() => onClickEdit(row)}>
      <TableCell scope="row">
        <Typography>{row.relationship ? GroupedReferenceType[row.relationship] : ''}</Typography>
      </TableCell>
      <TableCell scope="row">
        <Stack>
          <Typography>{row.name}</Typography>
          <Typography color={'text.secondary'}>{row.businessName}</Typography>
        </Stack>
      </TableCell>
      <TableCell scope="row">
        <Stack>
          <Typography>{row.address?.addressLine1}</Typography>
          <Typography>{row.address?.addressLine2}</Typography>
        </Stack>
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
    </StyledTableRow>
  );
});

export const ReferencesBrokerIndex = () => {
  const { application } = useParams();
  const {
    data: references,
    isLoading: isReferencesLoading,
    isSuccess: isReferencesSuccess,
  } = useReferences(application);
  const { mutate: deleteReference } = useDeleteReference();
  const { addNotification } = useNotifications();

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'References',
        icon: Add,
        onClick: () => navigate(`./create`),
      },
    ];
  }, [navigate]);

  const handleClickEdit = useCallback(
    (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      navigate(`./${row.id}`);
    },
    [navigate]
  );

  const handleClickDelete = useCallback(
    (row: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      if (!application || !row.id) return;

      deleteReference(
        { application, reference: row.id },
        {
          onSuccess: () => addNotification({ title: 'Successfully deleted reference', severity: 'success' }),
          onError: () => addNotification({ title: 'Failed to delete reference', severity: 'error' }),
        }
      );
    },
    [addNotification, application, deleteReference]
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="References" actions={pageActions} />
      </PageHeader>

      <PageContent isLoading={isReferencesLoading}>
        <TableContainer sx={{ width: '100%' }}>
          <Table data-testid="references-table">
            <TableHead>
              <TableRow>
                <TableCell size="small" width={180}>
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
                <TableCell size="small" width={55} />
              </TableRow>
            </TableHead>

            <TableBody>
              {isReferencesSuccess && references.length ? (
                references.map((reference) => (
                  <ReferenceRow
                    key={reference.id}
                    row={reference}
                    onClickEdit={handleClickEdit}
                    onClickDelete={handleClickDelete}
                  />
                ))
              ) : (
                <StyledTableRow noHover noCursor>
                  <TableCell scope="row" colSpan={5}>
                    <Typography>No references found.</Typography>
                  </TableCell>
                </StyledTableRow>
              )}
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
