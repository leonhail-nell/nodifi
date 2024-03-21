import { LayoutGrid, NavigationCard } from '@/components';
import { EquifaxReportTypeMap } from '@/constants';
import { EquifaxBaseProps } from '@/types';
import { styled } from '@mui/material/styles';
import { Link, LinkProps } from 'react-router-dom';

interface StyledLinkProps extends LinkProps {
  disabled?: boolean;
}

const StyledLink = styled(Link)<StyledLinkProps>(({ disabled }) => ({
  pointerEvents: disabled ? 'none' : 'auto',
}));

export const EquifaxReportCards = ({ canUseEquifax = false }: EquifaxBaseProps) => {
  return (
    <LayoutGrid columnSpacing={2} rowSpacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
      {EquifaxReportTypeMap.map((report) => (
        <StyledLink to={report.route ?? ''} disabled={canUseEquifax ? report.disabled : true} key={report.title}>
          <NavigationCard
            disabled={canUseEquifax ? report.disabled : true}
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
