import Inventory2Outlined from '@mui/icons-material/Inventory2Outlined';
import { Box, Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { organisations as paths } from '@nodifi/paths/shared/organisations.paths';
import {
  ArchiveOrganisationDialog,
  createActionsDisplayColumn,
  DateFormat,
  Modal,
  NodifiTable,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useGetDuplicateOrganisations,
  useGetOrganisation,
  useModal,
  useValidatedParams,
} from '@nodifi/ui';
import { createColumnHelper, type ColumnDef } from '@tanstack/react-table';
import { format } from 'date-fns';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate } from 'react-router-dom';

const DuplicateOrganisations = () => {
  const navigate = useNavigate();
  const { organisation } = useValidatedParams(['organisation']);
  const { data: organisationData } = useGetOrganisation(organisation);
  const [selectedOrganisation, setSelectedOrganisation] =
    useState<App.Crm.Organisations.Data.Responses.OrganisationRowData>();
  const [openArchiveDialog] = useModal(Modal.ArchiveOrganisationDialog);

  const { data: duplicates, isFetching: isFetchingDuplicates } = useGetDuplicateOrganisations(
    {
      abn: organisationData?.abn,
      ...(organisationData?.acn && { acn: organisationData.acn }),
      ...(organisationData?.legalEntityName && { legalName: organisationData.legalEntityName }),
      ...(organisationData?.businessName && { businessName: organisationData.businessName }),
    },
    {
      enabled: !!organisationData,
      throwOnError: true,
    }
  );

  const handleClickArchive = useCallback(
    (organisation: App.Crm.Organisations.Data.Responses.DuplicateData) => {
      setSelectedOrganisation(organisation as unknown as App.Crm.Organisations.Data.Responses.OrganisationRowData);
      openArchiveDialog();
    },
    [setSelectedOrganisation, openArchiveDialog]
  );

  const columnHelper = createColumnHelper<App.Crm.Organisations.Data.Responses.DuplicateData>();

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const columns = useMemo<ColumnDef<App.Crm.Organisations.Data.Responses.DuplicateData, any>[]>(
    () => [
      columnHelper.accessor('name', {
        header: 'Name',
        size: 200,
        enableSorting: true,
      }),
      columnHelper.accessor('abn', {
        header: 'ABN',
        size: 150,
      }),
      columnHelper.accessor('acn', {
        header: 'ACN',
        size: 150,
      }),
      columnHelper.accessor('createdAt', {
        header: 'Created',
        size: 150,
        enableSorting: true,
        cell: ({ row }) => (
          <Typography variant="small" noWrap>
            {row.original.createdAt ? format(new Date(row.original.createdAt), DateFormat.DAY_MONTH_YEAR_TIME) : '-'}
          </Typography>
        ),
      }),
      columnHelper.accessor('updatedAt', {
        header: 'Updated',
        size: 200,
        enableSorting: true,
        cell: ({ row }) => (
          <Stack direction={'row'} spacing={2} alignItems={'center'} justifyContent={'space-between'}>
            <Typography variant="small" noWrap>
              {row.original.updatedAt ? format(new Date(row.original.updatedAt), DateFormat.DAY_MONTH_YEAR_TIME) : '-'}
            </Typography>
            {row.original.isArchived ? (
              <Tooltip title={'Archived'} placement={'top'}>
                <Inventory2Outlined color={'warning'} fontSize={'small'} />
              </Tooltip>
            ) : (
              <Box />
            )}
          </Stack>
        ),
      }),
      createActionsDisplayColumn({
        getMenuItems: (org) => [
          {
            title: 'View',
            onClick: () => navigate(paths.organisations.organisation.href(org.id)),
          },
          {
            title: t('archiveText', { ns: 'newCrm', context: String(org?.isArchived) }),
            onClick: () => handleClickArchive(org),
          },
        ],
      }),
    ],
    [columnHelper, handleClickArchive, navigate]
  );

  return (
    <PageContainer disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Duplicate Organisations'} />
      </PageHeader>
      <PageContent>
        <NodifiTable
          getRowId={(row) => row.id}
          data={duplicates ?? []}
          columns={columns}
          isLoading={isFetchingDuplicates}
          rowConfig={{
            onClickRow: (row: App.Crm.Organisations.Data.Responses.DuplicateData) =>
              navigate(paths.organisations.organisation.href(row.id)),
          }}
        />
        <ArchiveOrganisationDialog organisation={selectedOrganisation} />
      </PageContent>
    </PageContainer>
  );
};

export default DuplicateOrganisations;
