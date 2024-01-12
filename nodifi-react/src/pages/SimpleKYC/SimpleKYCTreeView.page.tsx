import { PageContainer, PageHeader, PageTitle, PageTitleProps, SimpleKYCLoadingScreen } from '@/components';

import { useGetIndividualSimpleKYC } from '@/hooks';
import { useSimpleKYCContext } from '@/providers';
import { Download } from '@mui/icons-material';
import { Stack } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';

export const SimpleKYCTreeViewPage = () => {
  const { selectedEntity, setSelectedEntity, setGroupsDialog } = useSimpleKYCContext();

  const [showReport, setShowReport] = useState(false);
  const [hasTreeView, setHasTreeView] = useState(true);

  const individualSKYCResponse = useGetIndividualSimpleKYC(String(selectedEntity?.id), !hasTreeView);

  useEffect(() => {
    if (selectedEntity?.links?.tree) return;

    setHasTreeView(false);

    if (individualSKYCResponse?.data) {
      setSelectedEntity(individualSKYCResponse?.data.data);

      if (individualSKYCResponse?.data.data.links.tree) {
        setHasTreeView(true);
      }
    }
  }, [selectedEntity, individualSKYCResponse, setSelectedEntity]);

  const iframeLoaded = useCallback(() => {
    if (hasTreeView) {
      setShowReport(true);
    }
  }, [hasTreeView]);

  const openGroupsModal = useCallback(() => {
    setGroupsDialog(true);
  }, [setGroupsDialog]);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export PDF',
        icon: Download,
        component: 'a',
        href: selectedEntity?.links.pdf,
        variant: 'light',
      },
      {
        label: 'New Application',
        onClick: openGroupsModal,
      },
    ];
  }, [openGroupsModal, selectedEntity]);

  return (
    <PageContainer>
      {!showReport && <SimpleKYCLoadingScreen />}
      <Stack
        direction="column"
        spacing={2}
        sx={{
          height: 'calc(100vh - 90px)',
          visibility: showReport ? 'visible' : 'hidden',
          display: showReport ? 'flex' : 'none',
        }}
      >
        <PageHeader>
          <PageTitle title="Simple KYC Report" subtitle={selectedEntity?.entity} actions={pageActions} />
        </PageHeader>

        <iframe
          id="tree-view-iframe"
          src={selectedEntity?.links.tree}
          width="100%"
          style={{
            flexGrow: 1,
            marginBottom: '-1.5rem',
          }}
          onLoad={iframeLoaded}
        ></iframe>
      </Stack>
    </PageContainer>
  );
};
