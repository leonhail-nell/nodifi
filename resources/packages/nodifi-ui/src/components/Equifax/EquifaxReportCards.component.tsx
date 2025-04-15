import { styled } from '@mui/material/styles';
import { EquifaxEnumsReportType } from '@nodifi/types';
import { useMemo } from 'react';
import { Link, LinkProps } from 'react-router-dom';
import { EquifaxReportTypeMap } from '../../constants';
import { useCurrentUser, useEquifaxProducts } from '../../hooks';
import { EquifaxBaseProps } from '../../types';
import { NavigationCard } from '../Cards/NavigationCard.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface StyledLinkProps extends LinkProps {
  disabled?: boolean;
}

const StyledLink = styled(Link)<StyledLinkProps>(({ disabled }) => ({
  pointerEvents: disabled ? 'none' : 'auto',
}));

export const EquifaxReportCards = ({ canUseEquifax = false }: EquifaxBaseProps) => {
  const { data } = useCurrentUser();
  const { data: products, isFetched } = useEquifaxProducts();

  const FilteredEquifaxReportTypeMap = useMemo(() => {
    if (!isFetched) return [];
    return EquifaxReportTypeMap.map((report, index) => {
      return {
        ...report,
        title: products?.[index]?.title,
        description: products?.[index]?.description,
        chip: {
          label: products?.[index]?.price?.currency,
        },
      };
    }).filter(
      (report) =>
        (data?.user.userSettings.internal || report.title !== EquifaxEnumsReportType.ScoreSeeker) && !!report.route
    );
  }, [data?.user.userSettings.internal, isFetched, products]);

  return (
    <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      {FilteredEquifaxReportTypeMap.map((report) => (
        <StyledLink
          to={report.route ?? ''}
          disabled={!canUseEquifax || report.disabled}
          key={report.title}
          data-testid={`equifax-report-card-${report.title}`}
        >
          <NavigationCard
            disabled={!canUseEquifax || report.disabled}
            sx={{
              height: '100%',
            }}
            {...report}
          />
        </StyledLink>
      ))}
    </LayoutGrid>
  );
};
