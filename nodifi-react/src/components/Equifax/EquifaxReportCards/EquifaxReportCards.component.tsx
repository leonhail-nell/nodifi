import { LayoutGrid, NavigationCard } from '@/components';
import { EquifaxReportTypeMap } from '@/constants';
import { EquifaxBaseProps } from '@/types';

export const EquifaxReportCards = ({ canUseEquifax = false }: EquifaxBaseProps) => {
  return (
    <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      {EquifaxReportTypeMap.map((report) => (
        <NavigationCard
          {...report}
          disabled={canUseEquifax ? report.disabled : true}
          key={report.title}
          sx={{
            height: '100%',
          }}
        />
      ))}
    </LayoutGrid>
  );
};
