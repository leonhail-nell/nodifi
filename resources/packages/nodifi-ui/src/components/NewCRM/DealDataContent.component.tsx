import { Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { DateFormat } from '../../constants';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

interface DealDataContentProps {
  attribution: App.Data.Applications.ApplicationAttributionData | null;
  isLoading?: boolean;
}

export const DealDataContent = ({ attribution, isLoading }: DealDataContentProps) => {
  const formatClickIdType = () => {
    if (!attribution?.clickIdType || !attribution?.clickIdValue) {
      return null;
    }

    const typeCode: Record<string, string> = {
      Google: 'GCLID',
      Facebook: 'FBCLID',
      'Microsoft Ads': 'MSCLKID',
      LinkedIn: 'LI_Fat_ID',
    };

    return typeCode[attribution.clickIdType]
      ? `${attribution.clickIdType} ${typeCode[attribution.clickIdType]}`
      : attribution.clickIdType;
  };

  const formatCreatedAt = () => {
    if (!attribution?.createdAt) {
      return null;
    }
    return format(new Date(attribution.createdAt), DateFormat.DAY_MONTH_YEAR_TIME);
  };

  return (
    <Stack spacing={3}>
      {/* Inbound Attribution Section */}
      <Stack spacing={2}>
        <Typography variant="h4">Inbound Attribution</Typography>

        {/* UTM Fields Row */}
        <LayoutGrid container spacing={2}>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue
              keyText="Source"
              valueText={attribution?.utmSource}
              isLoading={isLoading}
              showSkeleton={isLoading}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue
              keyText="Medium"
              valueText={attribution?.utmMedium}
              isLoading={isLoading}
              showSkeleton={isLoading}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue
              keyText="Campaign"
              valueText={attribution?.utmCampaign}
              isLoading={isLoading}
              showSkeleton={isLoading}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue keyText="Term" valueText={attribution?.utmTerm} isLoading={isLoading} showSkeleton={isLoading} />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue
              keyText="Content"
              valueText={attribution?.utmContent}
              isLoading={isLoading}
              showSkeleton={isLoading}
            />
          </LayoutGridItem>
        </LayoutGrid>

        {/* Click ID Section */}
        <Typography variant="h6">Click ID</Typography>
        <LayoutGrid container spacing={2}>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue keyText="Type" valueText={formatClickIdType()} isLoading={isLoading} showSkeleton={isLoading} />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 6, sm: 4, md: 2 }}>
            <KeyValue
              keyText="Value"
              valueText={attribution?.clickIdValue}
              isLoading={isLoading}
              showSkeleton={isLoading}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>

      {/* Metadata Section */}
      <Stack spacing={2}>
        <Typography variant="h4">Metadata</Typography>
        <KeyValue keyText="Date Created" valueText={formatCreatedAt()} isLoading={isLoading} showSkeleton={isLoading} />
      </Stack>
    </Stack>
  );
};
