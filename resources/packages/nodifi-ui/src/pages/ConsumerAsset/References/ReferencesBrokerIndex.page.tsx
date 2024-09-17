import {
  ActionsMenu,
  DeleteDialog,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledTableRow,
} from '@/components';
import { Modal } from '@/constants';
import { useDeleteReference, useModal, useReferences } from '@/hooks';
import { useNotifications } from '@/providers';
import { NodifiEnumValuesRelationship } from '@/types/enums';
import { formatPhoneWithPattern } from '@/utils';
import { Add } from '@mui/icons-material';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { memo, useCallback, useMemo, useState } from 'react';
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

  const displayRelationship = useMemo(() => {
    switch (row.relationship) {
      case NodifiEnumValuesRelationship.LandlordPrivate:
        return 'Private';
      case NodifiEnumValuesRelationship.LandlordREAgent:
        return 'Agent';
      case NodifiEnumValuesRelationship.Accountant:
        return '';
      default:
        return row.relationship;
    }
  }, [row.relationship]);

  return (
    <StyledTableRow id={`reference-${row.id}`} onClick={() => onClickEdit(row)}>
      <TableCell scope="row">
        <Typography>{row.kind?.name}</Typography>
        <Typography color={'text.secondary'}>{displayRelationship}</Typography>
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
          <Typography>{formatPhoneWithPattern(row.phone)}</Typography>
          <Typography>{row.email}</Typography>
        </Stack>
      </TableCell>
      <TableCell scope="row" size="small">
        <ActionsMenu actions={referenceActions} />
      </TableCell>
    </StyledTableRow>
  );
});

type ButtonProps = {
  label?: string;
  to: string;
};

type ReferencesBrokerIndexProps = {
  backButtonProps: ButtonProps;
};

export const ReferencesBrokerIndex = ({ backButtonProps }: ReferencesBrokerIndexProps) => {
  const { application } = useParams();
  const {
    data: references,
    isLoading: isReferencesLoading,
    isSuccess: isReferencesSuccess,
  } = useReferences(application);
  const { mutate: deleteReference } = useDeleteReference();
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.DeleteDialog);
  const [clickedReference, setClickedReference] =
    useState<App.ApplicationForms.References.Data.Responses.ReferenceData>();

  const navigate = useNavigate();

  const pageActions = useMemo(() => {
    return [
      {
        label: 'Reference',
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
      setClickedReference(row);
      open();
    },
    [open]
  );

  const handleDeleteMutation = useCallback(
    (row?: App.ApplicationForms.References.Data.Responses.ReferenceData) => {
      if (!application || !row?.id) return;

      deleteReference(
        { application, reference: row.id },
        {
          onSuccess: () => close(),
          onError: () => addNotification({ title: 'Failed to delete reference', severity: 'error' }),
        }
      );
    },
    [addNotification, application, close, deleteReference]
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
                <TableCell size="small" width={180} sx={{ minWidth: 115 }}>
                  <Typography variant="body2">Reference Type</Typography>
                </TableCell>
                <TableCell size="small" sx={{ minWidth: 130 }}>
                  <Typography variant="body2">Contact Name</Typography>
                </TableCell>
                <TableCell size="small" sx={{ minWidth: 200 }}>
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

      <DeleteDialog
        title="Delete Reference?"
        open={!!isOpen}
        description={`Are you sure you want to delete the reference ${clickedReference?.name} from the application?`}
        onDelete={() => handleDeleteMutation(clickedReference)}
        onClose={() => close()}
        onCancel={() => close()}
      />

      <PageActions
        tertiaryAction={{
          text: backButtonProps.label ?? 'Back',
          onClick: () => navigate(backButtonProps.to),
        }}
      />
    </PageContainer>
  );
};
