import { NodifiEnumKindsIncome } from '@nodifi/types';
import { formatAbn } from '@nodifi/utils';
import { itemExists } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';

type BusinessDetailsRowProps = {
  kind: string;
  businessName?: string;
  employerName?: string;
  abn?: string;
  address?: string;
};

export const BusinessDetailsRow = ({ kind, businessName, employerName, abn, address }: BusinessDetailsRowProps) => {
  return (
    <LayoutGrid columnSpacing={2}>
      <LayoutGridItem breakPoints={{ sm: 3, md: 4 }}>
        {itemExists([NodifiEnumKindsIncome.CompanyDirector, NodifiEnumKindsIncome.SelfEmployed], kind) && (
          <KeyValue keyText={'Business Name'} valueText={businessName} />
        )}
        {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
          <KeyValue keyText={'Employer Name'} valueText={employerName} />
        )}
      </LayoutGridItem>

      <LayoutGridItem breakPoints={{ sm: 2, md: 2 }}>
        <KeyValue keyText={'ABN'} valueText={formatAbn(abn ?? '')} />
      </LayoutGridItem>

      <LayoutGridItem breakPoints={{ sm: 7, md: 6 }}>
        <KeyValue keyText={'Address'} valueText={address} />
      </LayoutGridItem>
    </LayoutGrid>
  );
};
