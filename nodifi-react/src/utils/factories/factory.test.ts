import { describe, expect, it } from 'vitest';
import { Factory } from './factory';

const FooBarFactory = new (class extends Factory<{ foo: string; bar: string }> {
  protected override definition() {
    return {
      foo: 'property1',
      bar: 'property2',
    };
  }

  public withLorem() {
    return this.afterCreate((obj) => ({
      ...obj,
      bar: 'lorem ipsum',
    }));
  }

  public withDuck() {
    return this.afterCreate(() => ({
      foo: 'rubber duck',
      bar: 'rubber duck',
    }));
  }
})();

describe('factory', () => {
  it('can create data objects', () => {
    const obj1 = FooBarFactory.create();
    const obj2 = FooBarFactory.withLorem().create();
    const obj3 = FooBarFactory.withLorem().withDuck().create();

    expect(obj1).toEqual({
      foo: 'property1',
      bar: 'property2',
    });

    expect(obj2).toEqual({
      foo: 'property1',
      bar: 'lorem ipsum',
    });

    expect(obj3).toEqual({
      foo: 'rubber duck',
      bar: 'rubber duck',
    });
  });

  it('resets after every creation', () => {
    FooBarFactory.withDuck().create();
    const obj2 = FooBarFactory.create();

    expect(obj2).toEqual({
      foo: 'property1',
      bar: 'property2',
    });
  });

  it('can create with additional properties', () => {
    const obj = FooBarFactory.create({
      foo: 'I am forever changed',
    });

    expect(obj.foo).toBe('I am forever changed');
  });

  it('can create many objects', () => {
    const collection = FooBarFactory.withDuck().createMany(5);

    expect(collection).toStrictEqual([
      { foo: 'rubber duck', bar: 'rubber duck' },
      { foo: 'rubber duck', bar: 'rubber duck' },
      { foo: 'rubber duck', bar: 'rubber duck' },
      { foo: 'rubber duck', bar: 'rubber duck' },
      { foo: 'rubber duck', bar: 'rubber duck' },
    ]);
  });

  it('can create many objects with additional properties', () => {
    const collection = FooBarFactory.withDuck().createMany(5, {
      bar: 'I am forever changed',
    });

    expect(collection).toStrictEqual([
      { foo: 'rubber duck', bar: 'I am forever changed' },
      { foo: 'rubber duck', bar: 'I am forever changed' },
      { foo: 'rubber duck', bar: 'I am forever changed' },
      { foo: 'rubber duck', bar: 'I am forever changed' },
      { foo: 'rubber duck', bar: 'I am forever changed' },
    ]);
  });
});
