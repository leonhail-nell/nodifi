import FormControlLabel from '@mui/material/FormControlLabel';
import Switch from '@mui/material/Switch';
import { useState } from 'react';

import {
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  PipelineSettlements,
  usePipelineSettlementsExpanded,
} from '@nodifi/ui';

const PipelineSettlementsPage = () => {
  const [showLastMonth, setShowLastMonth] = useState(false);
  const { data, isLoading } = usePipelineSettlementsExpanded(showLastMonth);

  if (isLoading) {
    return <PageLoader isLoading={isLoading} />;
  }

  return (
    <PageContainer size={false} disableGutters={false}>
      <PageHeader>
        <PageTitle
          title="Pipeline | Settlements"
          endAdornment={
            <FormControlLabel
              control={<Switch checked={showLastMonth} onChange={(e) => setShowLastMonth(e.target.checked)} />}
              label="Last Month"
            />
          }
        />
      </PageHeader>

      <PageContent gap={2} isLoading={isLoading}>
        {data && <PipelineSettlements data={data} />}
      </PageContent>
    </PageContainer>
  );
};

export default PipelineSettlementsPage;
