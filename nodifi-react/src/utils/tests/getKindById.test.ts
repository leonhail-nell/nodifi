import { describe, expect, it } from 'vitest';
import { getKindById } from '../common/getKindById';

const GetKindByIdFixtures = {
  MotorVehicle: '1',
  HeavyVehicle: '2',
  OtherEquipment: '3',
  LeisureGoods: '4',
};

describe('getKindById function', () => {
  it('should return the correct kind for the given id', () => {
    expect(getKindById(GetKindByIdFixtures, '1')).toStrictEqual({ id: '1', name: 'Motor Vehicle' });
    expect(getKindById(GetKindByIdFixtures, '2')).toStrictEqual({ id: '2', name: 'Heavy Vehicle' });
    expect(getKindById(GetKindByIdFixtures, '3')).toStrictEqual({ id: '3', name: 'Other Equipment' });
    expect(getKindById(GetKindByIdFixtures, '4')).toStrictEqual({ id: '4', name: 'Leisure Goods' });
  });

  it('should return an empty string if the id is not found', () => {
    expect(getKindById(GetKindByIdFixtures, '5')).toStrictEqual({ id: '5', name: '' });
    expect(getKindById(GetKindByIdFixtures, '6')).toStrictEqual({ id: '6', name: '' });
  });
});
