import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { individuals } from '@nodifi/paths/shared/individuals.paths';
import { organisations } from '@nodifi/paths/shared/organisations.paths';
import { CrmDealsEnumKeyPartyRole, NodifiEnumApplicantType } from '@nodifi/types';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router';
import { Modal } from '../../../constants';
import { useDeleteRelatedContact, useModal, useValidatedParams } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { ContactLink } from '../../common/ContactLink.component';
import { createActionsDisplayColumn } from '../../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { AddRelatedContactDrawer } from '../../Deals/RelatedContactDrawer/AddRelatedContactDrawer.component';
import { EditRelatedContactDrawer } from '../../Deals/RelatedContactDrawer/EditRelatedContactDrawer.component';

type InvolvedPartyRow = App.Crm.Deals.Data.Responses.InvolvedPartyRowData & { category: 'involvedParties' };
type RelatedContactRow = App.Crm.Deals.Data.Responses.RelatedContactRowData & { category: 'relatedContacts' };
type SummaryContactsTableData = InvolvedPartyRow | RelatedContactRow;

interface SummaryContactsTableProps {
  involvedParties: App.Crm.Deals.Data.Responses.InvolvedPartyRowData[];
  relatedContacts: App.Crm.Deals.Data.Responses.RelatedContactRowData[];
}

export const SummaryContactsTable = ({ involvedParties, relatedContacts }: SummaryContactsTableProps) => {
  const [selectedContact, setSelectedContact] = useState<App.Crm.Deals.Data.Responses.RelatedContactData | null>(null);
  const navigate = useNavigate();
  const [openAddRelatedContactDrawer] = useModal(Modal.AddRelatedContactDrawer);
  const [openEditRelatedContactDrawer] = useModal(Modal.EditRelatedContactDrawer);
  const columnHelper = createColumnHelper<SummaryContactsTableData>();
  const { application } = useValidatedParams('application');
  const { mutate: deleteRelatedContact } = useDeleteRelatedContact();
  const { addNotification } = useNotifications();

  const categoriesData = useMemo(
    () => [
      ...(involvedParties.map((party) => ({
        ...party,
        category: 'involvedParties' as const,
      })) ?? []),
      ...(relatedContacts.map((contact) => ({
        ...contact,
        category: 'relatedContacts' as const,
      })) ?? []),
    ],
    [involvedParties, relatedContacts]
  );

  const handleClickContact = useCallback(
    (person: RelatedContactRow) => {
      setSelectedContact(person.relatedContact);
      openEditRelatedContactDrawer();
    },
    [setSelectedContact, openEditRelatedContactDrawer]
  );

  const handleClickInvolvedParty = useCallback(
    (entity: InvolvedPartyRow) => {
      switch (entity.partyType) {
        case NodifiEnumApplicantType.Business:
          if (entity.organisationId) {
            navigate(organisations.organisations.organisation.href(entity.organisationId));
          }
          break;
        case NodifiEnumApplicantType.Person:
          if (entity.individualId) {
            navigate(individuals.individuals.individual.href(entity.individualId));
          }
          break;
      }
    },
    [navigate]
  );

  const handleRemoveContact = useCallback(
    (contact: RelatedContactRow) => {
      deleteRelatedContact(
        {
          application,
          relatedContact: contact.id,
        },
        {
          onSuccess: () => {
            addNotification({ title: 'Successfully removed contact.', severity: 'success' });
          },
          onError: () => addNotification({ title: 'Failed to remove contact', severity: 'error' }),
        }
      );
    },
    [addNotification, application, deleteRelatedContact]
  );

  const formatRole = useCallback((data: SummaryContactsTableData) => {
    switch (data.category) {
      case 'involvedParties':
        return (
          data.roles
            ?.map((role) =>
              (role === CrmDealsEnumKeyPartyRole.Spv || role === CrmDealsEnumKeyPartyRole.Guarantor) && data.purpose
                ? data.purpose
                : role
            )
            .join(', ') ?? ''
        );
      case 'relatedContacts':
        return data.roles.join(', ');
    }
  }, []);

  const handleClickRow = useCallback(
    (row: SummaryContactsTableData) => {
      return row.category === 'relatedContacts' ? handleClickContact(row) : handleClickInvolvedParty(row);
    },
    [handleClickContact, handleClickInvolvedParty]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<SummaryContactsTableData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        cell: ({ row }) => {
          const isBusiness = 'partyType' in row.original && row.original.partyType === NodifiEnumApplicantType.Business;
          return (
            <Stack direction={'row'} spacing={1} alignContent={'center'}>
              {isBusiness ? <BusinessOutlined fontSize={'small'} /> : <PersonOutlineOutlined fontSize={'small'} />}
              <Typography noWrap>{row.original?.name}</Typography>
            </Stack>
          );
        },
        meta: {
          isGrow: true,
        },
      }),
      columnHelper.accessor('roles', {
        header: 'Roles',
        size: 250,
        meta: {
          textOverflow: true,
        },
        cell: ({ row }) => <Typography noWrap>{formatRole(row.original)}</Typography>,
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 200,
        meta: {
          textOverflow: true,
        },
        cell: ({ row }) =>
          !row.original.phone ? (
            <Typography>—</Typography>
          ) : (
            <ContactLink
              noWrap
              href={`tel:${row.original.phone}`}
              onClick={(e) => e.stopPropagation()}
              value={formatPhoneWithPattern(row.original.phone)}
            />
          ),
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 300,
        meta: {
          textOverflow: true,
        },
        cell: ({ row }) =>
          !row.original.email ? (
            <Typography>—</Typography>
          ) : (
            <ContactLink
              noWrap
              href={`mailto:${row.original.email}`}
              onClick={(e) => e.stopPropagation()}
              value={row.original.email}
            />
          ),
      }),
      columnHelper.accessor('category', {
        header: 'Category',
      }),
      createActionsDisplayColumn({
        getMenuItems: (entity) =>
          entity.category === 'relatedContacts'
            ? [
                {
                  title: 'Remove',
                  onClick: () => {
                    handleRemoveContact(entity);
                  },
                },
              ]
            : [],
      }),
    ],
    [columnHelper, formatRole, handleRemoveContact]
  );

  return (
    <>
      <NodifiTable
        data={categoriesData ?? []}
        columns={columns}
        rowConfig={{
          onClickRow: (row: SummaryContactsTableData) => handleClickRow(row),
        }}
        groupingConfig={{
          columnIds: ['category'],
          expanded: true,
          groupConfigs: [
            {
              id: 'involvedParties',
              name: 'Key Parties',
              alwaysShow: true,
            },
            {
              id: 'relatedContacts',
              name: 'Related Parties',
              alwaysShow: true,
            },
          ],
          renderGroupRow: ({ config }) => (
            <Stack
              direction="row"
              spacing={2}
              alignItems="center"
              justifyContent={'space-between'}
              sx={{ width: '100%' }}
            >
              <Typography>{config.name}</Typography>
              {config.id === 'relatedContacts' && (
                <Button
                  size="small"
                  variant="text"
                  sx={{ paddingTop: 0, paddingBottom: 0 }}
                  onClick={() => openAddRelatedContactDrawer()}
                  startIcon={<AddOutlinedIcon />}
                >
                  Party
                </Button>
              )}
            </Stack>
          ),
        }}
      />
      <EditRelatedContactDrawer contact={selectedContact} />
      <AddRelatedContactDrawer />
    </>
  );
};
