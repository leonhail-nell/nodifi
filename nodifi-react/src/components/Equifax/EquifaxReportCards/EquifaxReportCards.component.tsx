import { LayoutGrid, NavigationCard, NavigationCardProps } from '@/components';
import { EquifaxReportTypeMap } from '@/constants';
import { useCurrentUser } from '@/hooks';
import { EquifaxBaseProps } from '@/types';
import { EquifaxEnumsReportType } from '@/types/enums';
import { styled } from '@mui/material/styles';
import { useCallback } from 'react';
import { Link, LinkProps } from 'react-router-dom';

interface StyledLinkProps extends LinkProps {
  disabled?: boolean;
}

const StyledLink = styled(Link)<StyledLinkProps>(({ disabled }) => ({
  pointerEvents: disabled ? 'none' : 'auto',
}));

export const EquifaxReportCards = ({ canUseEquifax = false }: EquifaxBaseProps) => {
  const { data } = useCurrentUser();

  const isCardDisabled = useCallback(
    (report: NavigationCardProps) =>
      (report.title === EquifaxEnumsReportType.ScoreSeeker && !data?.user.userSettings.internal) ||
      !canUseEquifax ||
      report.disabled,
    [data, canUseEquifax]
  );

  return (
    <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      {EquifaxReportTypeMap.map((report) => {
        return (
          <StyledLink to={report.route ?? ''} disabled={isCardDisabled(report)} key={report.title}>
            <NavigationCard
              disabled={isCardDisabled(report)}
              sx={{
                height: '100%',
              }}
              {...report}
            />
          </StyledLink>
        );
      })}
    </LayoutGrid>
  );
};
