
/*

  the machine in the garden

  file: LLNode.java (linked list node)
  created March, 1997 by brian o bush, gearhead

*/

class LLNode
{
    private Object element_;
    private LLNode next_;
    private LLNode prev_;

    final LLNode prev()
    {
        return prev_;
    }

    final void prev(LLNode lLNode)
    {
        prev_ = lLNode;
    }

    LLNode(Object object, LLNode lLNode1, LLNode lLNode2)
    {
        element_ = object;
        prev_ = lLNode1;
        next_ = lLNode2;
    }

    LLNode(Object object)
    {
        this(object, null, null);
    }

    LLNode()
    {
        this(null, null, null);
    }

    final LLNode next()
    {
        return next_;
    }

    final void next(LLNode lLNode)
    {
        next_ = lLNode;
    }

    public final Object element()
    {
        return element_;
    }

    public final void element(Object object)
    {
        element_ = object;
    }
}
