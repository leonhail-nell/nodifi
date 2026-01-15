import AddOutlinedIcon from '@mui/icons-material/AddOutlined';
import BusinessOutlined from '@mui/icons-material/BusinessOutlined';
import PersonOutlineOutlined from '@mui/icons-material/PersonOutlineOutlined';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumApplicantType, NodifiEnumKindsPart } from '@nodifi/types';
import { getKindById } from '@nodifi/utils';
import { ColumnDef, createColumnHelper } from '@tanstack/react-table';
import { useCallback, useMemo, useState } from 'react';
import { Modal } from '../../../constants';
import { useModal } from '../../../hooks';
import { createActionsDisplayColumn } from '../../common/NodifiTable/helpers/createActionsDisplayColumn';
import { NodifiTable } from '../../common/NodifiTable/NodifiTable.component';
import { AddRelatedContactDrawer } from '../../Deals/RelatedContactDrawer/AddRelatedContactDrawer.component';
import { EditRelatedContactDrawer } from '../../Deals/RelatedContactDrawer/EditRelatedContactDrawer.component';

type SummaryContactsTableData = (
  | App.Crm.Deals.Data.Responses.InvolvedPartyRowData
  | App.Crm.Deals.Data.Responses.RelatedContactRowData
) & { category: 'involvedParties' | 'relatedContacts' };

interface SummaryContactsTableProps {
  involvedParties: App.Crm.Deals.Data.Responses.InvolvedPartyRowData[];
  relatedContacts: App.Crm.Deals.Data.Responses.RelatedContactRowData[];
}

export const SummaryContactsTable = ({ involvedParties, relatedContacts }: SummaryContactsTableProps) => {
  const [selectedContact, setSelectedContact] = useState<
    App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData | null
  >(null);
  const [openAddRelatedContactDrawer] = useModal(Modal.AddRelatedContactDrawer);
  const [openEditRelatedContactDrawer] = useModal(Modal.EditRelatedContactDrawer);
  const columnHelper = createColumnHelper<SummaryContactsTableData>();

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
    (person: unknown) => {
      setSelectedContact(
        person as App.Crm.Deals.Data.Responses.IndividualData | App.Crm.Deals.Data.Responses.OrganisationData
      );
      openEditRelatedContactDrawer();
    },
    [setSelectedContact, openEditRelatedContactDrawer]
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
        id: 'Roles',
        header: 'Roles',
        size: 400,
        meta: {
          textOverflow: true,
        },
        cell: (context) => (
          <Stack direction={'row'} alignItems={'center'} spacing={1}>
            {context.getValue().map((value: string) => getKindById(NodifiEnumKindsPart, value).name)}
          </Stack>
        ),
      }),
      columnHelper.accessor('phone', {
        header: 'Phone',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('email', {
        header: 'Email',
        size: 200,
        meta: {
          textOverflow: true,
        },
      }),
      columnHelper.accessor('category', {
        header: 'Category',
      }),
      createActionsDisplayColumn({
        getMenuItems: (entity) =>
          entity.category === 'relatedContacts'
            ? [
                {
                  title: 'View',
                  onClick: () => {
                    handleClickContact(entity);
                  },
                },
              ]
            : [],
      }),
    ],
    [columnHelper, handleClickContact]
  );

  return (
    <>
      <NodifiTable
        data={categoriesData ?? []}
        columns={columns}
        groupingConfig={{
          columnIds: ['category'],
          expanded: true,
          renderGroupRow: ({ row }) => (
            <Stack
              direction="row"
              spacing={2}
              alignItems="center"
              justifyContent={'space-between'}
              sx={{ width: '100%' }}
            >
              <Typography>{row.original.category}</Typography>
              {row.original.category === 'relatedContacts' && (
                <Button
                  size="small"
                  variant="text"
                  sx={{ paddingTop: 0, paddingBottom: 0 }}
                  onClick={() => openAddRelatedContactDrawer()}
                  startIcon={<AddOutlinedIcon />}
                >
                  Contact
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
