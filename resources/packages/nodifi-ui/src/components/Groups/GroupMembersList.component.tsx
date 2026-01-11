import { Stack, Typography } from '@mui/material';
import { CrmEnumEntityType } from '@nodifi/types';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { Modal } from '../../constants';
import { useDeleteGroupMember, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { DeleteDialog } from '../common/DeleteDialog.component';
import { createActionsDisplayColumn } from '../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../common/NodifiTable/NodifiTable.component';

interface GroupMembersListProps {
  members: App.Crm.Collections.Data.Responses.CollectionMemberRowData[];
  isFetching: boolean;
  group?: string;
}

export const GroupMembersList = ({ members, isFetching, group }: GroupMembersListProps) => {
  const navigate = useNavigate();
  const { addNotification } = useNotifications();
  const { mutate: deleteMember, isPending: isDeletingMember } = useDeleteGroupMember();
  const [openDeleteDialog, close, isOpen] = useModal(Modal.DeleteDialog);
  const [member, setMember] = useState('');

  const handleClickMember = useCallback(
    (member: App.Crm.Collections.Data.Responses.CollectionMemberRowData) => {
      if (member.contactType === CrmEnumEntityType.Individual) {
        return navigate(`/individauls/${member.id}`);
      }

      return navigate(`/organisations/${member.id}`);
    },
    [navigate]
  );

  const handleDeleteMember = useCallback(() => {
    if (!group || !member) return;

    deleteMember(
      { group, member },
      {
        onSuccess: () => {
          close();
        },
        onError: () => {
          addNotification({ title: 'Failed to delete member', severity: 'error' });
        },
      }
    );
  }, [addNotification, group, member, close, deleteMember]);

  const columnHelper = createColumnHelper<App.Crm.Collections.Data.Responses.CollectionMemberRowData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Collections.Data.Responses.CollectionMemberRowData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        minSize: 300,
      }),
      columnHelper.accessor('contactType', {
        header: 'Contact Type',
        size: 200,
      }),
      {
        id: 'primaryContact',
        header: 'Primary Contact',
        size: 200,
      },
      createActionsDisplayColumn({
        getMenuItems: (row: App.Crm.Collections.Data.Responses.CollectionMemberRowData) => [
          {
            title: 'View',
            onClick: () => handleClickMember(row),
          },
          {
            title: 'Remove from group',
            onClick: () => {
              setMember(row.id);
              openDeleteDialog();
            },
          },
        ],
      }),
    ],
    [columnHelper, handleClickMember, openDeleteDialog, setMember]
  );

  return (
    <Stack spacing={2}>
      <Typography color={'textSecondary'}>Members are individuals or entities which make up this group.</Typography>
      <NodifiTable
        slotProps={{
          tableProps: {
            'data-testid': 'group-members-list-table',
          },
        }}
        data={members}
        columns={columns}
        isLoading={isFetching}
        rowConfig={{
          onClickRow: (row: App.Crm.Collections.Data.Responses.CollectionMemberRowData) => handleClickMember(row),
        }}
      />
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this member?"
        isLoading={isDeletingMember}
        onDelete={handleDeleteMember}
        onClose={close}
        onCancel={close}
      />
    </Stack>
  );
};
